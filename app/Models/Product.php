<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Product extends Model
{
    public function all(string $search = '', bool $onlyActive = false): array
    {
        $conditions = [];
        $params = [];
        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR sku LIKE ?)';
            $term = '%' . $search . '%';
            $params = [$term, $term];
        }
        if ($onlyActive) {
            $conditions[] = 'active = 1';
        }

        $sql = 'SELECT * FROM products';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY name';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM products WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO products (name, sku, description, price, stock, tax_rate, active) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute($this->values($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE products SET name = ?, sku = ?, description = ?, price = ?, stock = ?, tax_rate = ?, active = ? WHERE id = ?'
        );
        $values = $this->values($data);
        $values[] = $id;
        $statement->execute($values);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $statement->execute([$id]);
    }

    private function values(array $data): array
    {
        $description = trim((string) ($data['description'] ?? ''));
        return [
            trim($data['name']),
            strtoupper(trim($data['sku'])),
            $description === '' ? null : $description,
            round((float) $data['price'], 2),
            round((float) $data['stock'], 2),
            round((float) $data['tax_rate'], 2),
            (int) $data['active'],
        ];
    }
}

