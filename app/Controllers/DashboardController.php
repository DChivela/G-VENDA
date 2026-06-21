<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Sale;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->render('dashboard/index', [
            'title' => 'Visão geral',
            'stats' => (new Sale())->dashboard(),
        ]);
    }
}

