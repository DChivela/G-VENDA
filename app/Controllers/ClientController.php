<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Client;
use PDOException;

final class ClientController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $search = trim((string) ($_GET['q'] ?? ''));
        $this->render('clients/index', [
            'title' => 'Clientes',
            'clients' => (new Client())->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->render('clients/form', ['title' => 'Novo cliente', 'client' => null]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->validateInput('/clients/create');
        try {
            (new Client())->create($_POST);
            Flash::set('success', 'Cliente registado com sucesso.');
            redirect('/clients');
        } catch (PDOException) {
            $this->backWithErrors(['nif' => 'O NIF informado já está em uso.'], '/clients/create');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();
        $client = (new Client())->find($id);
        if (!$client) {
            $this->notFound();
        }
        $this->render('clients/form', ['title' => 'Editar cliente', 'client' => $client]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();
        $model = new Client();
        if (!$model->find($id)) {
            $this->notFound();
        }
        $this->validateInput("/clients/{$id}/edit");
        try {
            $model->update($id, $_POST);
            Flash::set('success', 'Dados do cliente atualizados.');
            redirect('/clients');
        } catch (PDOException) {
            $this->backWithErrors(['nif' => 'O NIF informado já está em uso.'], "/clients/{$id}/edit");
        }
    }

    public function destroy(int $id): void
    {
        Auth::requireAdmin();
        try {
            (new Client())->delete($id);
            Flash::set('success', 'Cliente eliminado.');
        } catch (PDOException) {
            Flash::set('error', 'Este cliente possui vendas associadas e não pode ser eliminado.');
        }
        redirect('/clients');
    }

    private function validateInput(string $fallback): void
    {
        $errors = $this->validateRequired(['name' => 'nome']);
        if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
        }
        if ($errors) {
            $this->backWithErrors($errors, $fallback);
        }
    }

    private function notFound(): never
    {
        http_response_code(404);
        $this->render('errors/404');
        exit;
    }
}

