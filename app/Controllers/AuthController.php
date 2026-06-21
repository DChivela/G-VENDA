<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::user()) {
            redirect('/');
        }
        $this->render('auth/login', [], 'layouts/guest');
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            Flash::set('error', 'Preencha um e-mail válido e a palavra-passe.');
            Flash::set('old', ['email' => $email]);
            redirect('/login');
        }

        if (!Auth::attempt($email, $password)) {
            Flash::set('error', 'Credenciais inválidas ou utilizador inativo.');
            Flash::set('old', ['email' => $email]);
            redirect('/login');
        }

        Flash::set('success', 'Bem-vindo ao centro de vendas.');
        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}

