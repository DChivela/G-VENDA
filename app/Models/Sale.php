<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use RuntimeException;
use Throwable;

final class Sale extends Model
{
    public function all(string $search = ''): array
    {
        $sql = 'SELECT s.*, c.name AS client_name, u.name AS user_name
                FROM sales s
                JOIN clients c ON c.id = s.client_id
                JOIN users u ON u.id = s.user_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE s.invoice_number LIKE ? OR c.name LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term];
        }
        $sql .= ' ORDER BY s.issued_at DESC, s.id DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function findWithItems(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT s.*, c.name AS client_name, c.nif AS client_nif, c.email AS client_email,
                    c.phone AS client_phone, c.address AS client_address, u.name AS user_name
             FROM sales s
             JOIN clients c ON c.id = s.client_id
             JOIN users u ON u.id = s.user_id
             WHERE s.id = ?'
        );
        $statement->execute([$id]);
        $sale = $statement->fetch();
        if (!$sale) {
            return null;
        }

        $items = $this->db->prepare('SELECT * FROM sale_items WHERE sale_id = ? ORDER BY id');
        $items->execute([$id]);
        $sale['items'] = $items->fetchAll();
        return $sale;
    }

    public function issue(int $clientId, int $userId, array $items, string $notes = ''): int
    {
        if ($items === []) {
            throw new RuntimeException('Adicione pelo menos um produto à venda.');
        }

        $this->db->beginTransaction();
        try {
            $client = $this->db->prepare('SELECT id FROM clients WHERE id = ?');
            $client->execute([$clientId]);
            if (!$client->fetch()) {
                throw new RuntimeException('O cliente selecionado não existe.');
            }

            $calculated = [];
            $subtotal = 0.0;
            $discountTotal = 0.0;
            $taxTotal = 0.0;
            $grandTotal = 0.0;

            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = round((float) ($item['quantity'] ?? 0), 2);
                $discountPercent = min(100, max(0, round((float) ($item['discount_percent'] ?? 0), 2)));
                if ($productId < 1 || $quantity <= 0) {
                    throw new RuntimeException('Existe um item de venda inválido.');
                }

                $productStatement = $this->db->prepare('SELECT * FROM products WHERE id = ? AND active = 1 FOR UPDATE');
                $productStatement->execute([$productId]);
                $product = $productStatement->fetch();
                if (!$product) {
                    throw new RuntimeException('Um dos produtos já não está disponível.');
                }
                if ((float) $product['stock'] < $quantity) {
                    throw new RuntimeException("Stock insuficiente para {$product['name']}.");
                }

                $lineSubtotal = round((float) $product['price'] * $quantity, 2);
                $lineDiscount = round($lineSubtotal * $discountPercent / 100, 2);
                $taxable = $lineSubtotal - $lineDiscount;
                $lineTax = round($taxable * (float) $product['tax_rate'] / 100, 2);
                $lineTotal = round($taxable + $lineTax, 2);

                $calculated[] = compact(
                    'product', 'quantity', 'discountPercent', 'lineSubtotal', 'lineDiscount', 'lineTax', 'lineTotal'
                );
                $subtotal += $lineSubtotal;
                $discountTotal += $lineDiscount;
                $taxTotal += $lineTax;
                $grandTotal += $lineTotal;

                $stock = $this->db->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
                $stock->execute([$quantity, $productId]);
            }

            $temporaryNumber = 'TMP-' . bin2hex(random_bytes(8));
            $saleStatement = $this->db->prepare(
                'INSERT INTO sales (invoice_number, client_id, user_id, issued_at, notes, subtotal, discount_amount, tax_amount, total)
                 VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?)'
            );
            $saleStatement->execute([
                $temporaryNumber,
                $clientId,
                $userId,
                trim($notes) ?: null,
                round($subtotal, 2),
                round($discountTotal, 2),
                round($taxTotal, 2),
                round($grandTotal, 2),
            ]);
            $saleId = (int) $this->db->lastInsertId();
            $invoiceNumber = sprintf('FT %s/%06d', date('Y'), $saleId);
            $updateNumber = $this->db->prepare('UPDATE sales SET invoice_number = ? WHERE id = ?');
            $updateNumber->execute([$invoiceNumber, $saleId]);

            $itemStatement = $this->db->prepare(
                'INSERT INTO sale_items
                 (sale_id, product_id, product_name, sku, quantity, unit_price, discount_percent, tax_rate,
                  line_subtotal, line_discount, line_tax, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($calculated as $line) {
                $product = $line['product'];
                $itemStatement->execute([
                    $saleId,
                    $product['id'],
                    $product['name'],
                    $product['sku'],
                    $line['quantity'],
                    $product['price'],
                    $line['discountPercent'],
                    $product['tax_rate'],
                    $line['lineSubtotal'],
                    $line['lineDiscount'],
                    $line['lineTax'],
                    $line['lineTotal'],
                ]);
            }

            $this->db->commit();
            return $saleId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function dashboard(): array
    {
        $stats = [];
        $stats['today_total'] = (float) $this->db->query(
            "SELECT COALESCE(SUM(total), 0) FROM sales WHERE status = 'issued' AND DATE(issued_at) = CURDATE()"
        )->fetchColumn();
        $stats['month_total'] = (float) $this->db->query(
            "SELECT COALESCE(SUM(total), 0) FROM sales WHERE status = 'issued' AND YEAR(issued_at) = YEAR(CURDATE()) AND MONTH(issued_at) = MONTH(CURDATE())"
        )->fetchColumn();
        $stats['clients'] = (int) $this->db->query('SELECT COUNT(*) FROM clients')->fetchColumn();
        $stats['low_stock'] = (int) $this->db->query('SELECT COUNT(*) FROM products WHERE active = 1 AND stock <= 5')->fetchColumn();
        $stats['recent'] = $this->db->query(
            'SELECT s.id, s.invoice_number, s.issued_at, s.total, c.name AS client_name
             FROM sales s JOIN clients c ON c.id = s.client_id
             ORDER BY s.issued_at DESC, s.id DESC LIMIT 5'
        )->fetchAll();
        return $stats;
    }
}
