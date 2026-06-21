<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\User;
use PDOException;

final class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $search = trim((string) ($_GET['q'] ?? ''));
        $this->render('users/index', [
            'title' => 'Utilizadores',
            'users' => (new User())->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        $this->render('users/form', ['title' => 'Novo utilizador', 'editingUser' => null]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $this->validateInput('/users/create', true);
        try {
            (new User())->create($this->payload());
            Flash::set('success', 'Utilizador criado com sucesso.');
            redirect('/users');
        } catch (PDOException) {
            $this->backWithErrors(['email' => 'Este e-mail já pertence a outro utilizador.'], '/users/create');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireAdmin();
        $user = (new User())->find($id);
        if (!$user) {
            $this->notFound();
        }
        $this->render('users/form', ['title' => 'Editar utilizador', 'editingUser' => $user]);
    }

    public function update(int $id): void
    {
        Auth::requireAdmin();
        $model = new User();
        if (!$model->find($id)) {
            $this->notFound();
        }
        $this->validateInput("/users/{$id}/edit", false);
        $payload = $this->payload();
        if ($id === Auth::id()) {
            $payload['active'] = 1;
        }
        try {
            $model->update($id, $payload);
            Flash::set('success', 'Utilizador atualizado.');
            redirect('/users');
        } catch (PDOException) {
            $this->backWithErrors(['email' => 'Este e-mail já pertence a outro utilizador.'], "/users/{$id}/edit");
        }
    }

    public function destroy(int $id): void
    {
        Auth::requireAdmin();
        if ($id === Auth::id()) {
            Flash::set('error', 'Não pode eliminar a sua própria conta.');
            redirect('/users');
        }
        try {
            (new User())->delete($id);
            Flash::set('success', 'Utilizador eliminado.');
        } catch (PDOException) {
            Flash::set('error', 'Este utilizador emitiu vendas e não pode ser eliminado. Desative-o.');
        }
        redirect('/users');
    }

    private function validateInput(string $fallback, bool $passwordRequired): void
    {
        $required = ['name' => 'nome', 'email' => 'e-mail', 'role' => 'perfil'];
        if ($passwordRequired) {
            $required['password'] = 'palavra-passe';
        }
        $errors = $this->validateRequired($required);
        if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
        }
        if (!in_array($_POST['role'] ?? '', ['admin', 'normal'], true)) {
            $errors['role'] = 'Selecione um perfil válido.';
        }
        if (!empty($_POST['password']) && strlen((string) $_POST['password']) < 8) {
            $errors['password'] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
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

