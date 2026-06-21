<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use Throwable;

final class SaleController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $search = trim((string) ($_GET['q'] ?? ''));
        $this->render('sales/index', [
            'title' => 'Vendas',
            'sales' => (new Sale())->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->render('sales/create', [
            'title' => 'Emitir fatura',
            'clients' => (new Client())->all(),
            'products' => (new Product())->all('', true),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $clientId = (int) ($_POST['client_id'] ?? 0);
        $productIds = is_array($_POST['product_id'] ?? null) ? $_POST['product_id'] : [];
        $quantities = is_array($_POST['quantity'] ?? null) ? $_POST['quantity'] : [];
        $discounts = is_array($_POST['discount_percent'] ?? null) ? $_POST['discount_percent'] : [];

        $items = [];
        foreach ($productIds as $index => $productId) {
            if ((int) $productId < 1) {
                continue;
            }
            $items[] = [
                'product_id' => (int) $productId,
                'quantity' => $quantities[$index] ?? 0,
                'discount_percent' => $discounts[$index] ?? 0,
            ];
        }

        if ($clientId < 1 || !$items) {
            $this->backWithErrors(['sale' => 'Selecione um cliente e adicione pelo menos um produto.'], '/sales/create');
        }

        try {
            $saleId = (new Sale())->issue($clientId, (int) Auth::id(), $items, (string) ($_POST['notes'] ?? ''));
            Flash::set('success', 'Fatura emitida com sucesso.');
            redirect("/sales/{$saleId}");
        } catch (Throwable $exception) {
            $this->backWithErrors(['sale' => $exception->getMessage()], '/sales/create');
        }
    }

    public function show(int $id): void
    {
        Auth::requireLogin();
        $sale = (new Sale())->findWithItems($id);
        if (!$sale) {
            $this->notFound();
        }
        $this->render('sales/show', ['title' => $sale['invoice_number'], 'sale' => $sale]);
    }

    public function print(int $id): void
    {
        Auth::requireLogin();
        $sale = (new Sale())->findWithItems($id);
        if (!$sale) {
            $this->notFound();
        }
        $this->render('sales/print', ['title' => $sale['invoice_number'], 'sale' => $sale], 'layouts/print');
    }

    private function notFound(): never
    {
        http_response_code(404);
        $this->render('errors/404');
        exit;
    }
}
