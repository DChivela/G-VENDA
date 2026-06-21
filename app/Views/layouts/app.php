<?php

use App\Core\Auth;

$pageTitle = isset($title) ? $title . ' · ' . config('name') : config('name');
$success = flash('success');
$error = flash('error');
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07111f">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('/assets/css/app.css') ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a href="<?= url('/') ?>" class="brand">
            <span class="brand-mark">G</span>
            <span><strong>G-Venda</strong><small>sales intelligence</small></span>
        </a>

        <nav class="main-nav">
            <span class="nav-label">Operação</span>
            <a class="<?= active_nav('/') ?>" href="<?= url('/') ?>"><span>◫</span> Visão geral</a>
            <a class="<?= active_nav('/sales') ?>" href="<?= url('/sales') ?>"><span>↗</span> Vendas</a>
            <a class="<?= active_nav('/clients') ?>" href="<?= url('/clients') ?>"><span>◎</span> Clientes</a>
            <a class="<?= active_nav('/products') ?>" href="<?= url('/products') ?>"><span>◇</span> Produtos</a>
            <?php if (Auth::isAdmin()): ?>
                <span class="nav-label nav-label-spaced">Administração</span>
                <a class="<?= active_nav('/users') ?>" href="<?= url('/users') ?>"><span>⌘</span> Utilizadores</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <span class="avatar"><?= e(mb_strtoupper(mb_substr(Auth::user()['name'], 0, 1))) ?></span>
                <span><strong><?= e(Auth::user()['name']) ?></strong><small><?= Auth::isAdmin() ? 'Administrador' : 'Operador' ?></small></span>
            </div>
            <form method="post" action="<?= url('/logout') ?>">
                <?= csrf_field() ?>
                <button class="logout-button" type="submit" title="Terminar sessão">↪</button>
            </form>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="menu-button" type="button" data-menu-toggle aria-label="Abrir menu">☰</button>
            <div>
                <p class="eyebrow"><?= e(date('l, d \d\e F')) ?></p>
                <h1><?= e($title ?? 'G-Venda') ?></h1>
            </div>
            <a class="button button-primary topbar-action" href="<?= url('/sales/create') ?>"><span>＋</span> Nova venda</a>
        </header>

        <section class="page-content">
            <?php if ($success): ?><div class="alert alert-success" data-alert><span>✓</span><?= e($success) ?><button>×</button></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error" data-alert><span>!</span><?= e($error) ?><button>×</button></div><?php endif; ?>
            <?= $content ?>
        </section>
    </main>
</div>
<div class="sidebar-backdrop" data-menu-toggle></div>
<script src="<?= url('/assets/js/app.js') ?>"></script>
</body>
</html>

