<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Product;
use PDOException;

final class ProductController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $search = trim((string) ($_GET['q'] ?? ''));
        $this->render('products/index', [
            'title' => 'Produtos',
            'products' => (new Product())->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        $this->render('products/form', ['title' => 'Novo produto', 'product' => null]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $this->validateInput('/products/create');
        try {
            (new Product())->create($this->payload());
            Flash::set('success', 'Produto criado e pronto para vender.');
            redirect('/products');
        } catch (PDOException) {
            $this->backWithErrors(['sku' => 'O código/SKU já está em uso.'], '/products/create');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireAdmin();
        $product = (new Product())->find($id);
        if (!$product) {
            $this->notFound();
        }
        $this->render('products/form', ['title' => 'Editar produto', 'product' => $product]);
    }

    public function update(int $id): void
    {
        Auth::requireAdmin();
        $model = new Product();
        if (!$model->find($id)) {
            $this->notFound();
        }
        $this->validateInput("/products/{$id}/edit");
        try {
            $model->update($id, $this->payload());
            Flash::set('success', 'Produto atualizado.');
            redirect('/products');
        } catch (PDOException) {
            $this->backWithErrors(['sku' => 'O código/SKU já está em uso.'], "/products/{$id}/edit");
        }
    }

    public function destroy(int $id): void
    {
        Auth::requireAdmin();
        try {
            (new Product())->delete($id);
            Flash::set('success', 'Produto eliminado.');
        } catch (PDOException) {
            Flash::set('error', 'Este produto já consta numa fatura. Desative-o em vez de eliminar.');
        }
        redirect('/products');
    }

    private function validateInput(string $fallback): void
    {
        $errors = $this->validateRequired([
            'name' => 'nome', 'sku' => 'código', 'price' => 'preço', 'stock' => 'stock', 'tax_rate' => 'IVA',
        ]);
        foreach (['price' => 'preço', 'stock' => 'stock', 'tax_rate' => 'IVA'] as $field => $label) {
            if (isset($_POST[$field]) && (!is_numeric($_POST[$field]) || (float) $_POST[$field] < 0)) {
                $errors[$field] = "O {$label} deve ser um número igual ou superior a zero.";
            }
        }
        if (isset($_POST['tax_rate']) && (float) $_POST['tax_rate'] > 100) {
            $errors['tax_rate'] = 'A taxa de IVA não pode exceder 100%.';
        }
        if ($errors) {
            $this->backWithErrors($errors, $fallback);
        }
    }

    private function payload(): array
    {
        return array_merge($_POST, ['active' => isset($_POST['active']) ? 1 : 0]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        $this->render('errors/404');
        exit;
    }
}

