<?php
$old = flash('old') ?? [];
$error = flash('error');
?>
<main class="login-screen">
    <section class="login-story">
        <a class="brand brand-light" href="#"><span class="brand-mark">G</span><span><strong>G-Venda</strong><small>sales intelligence</small></span></a>
        <div class="story-copy">
            <span class="pulse-badge"><i></i> Operação sincronizada</span>
            <h1>Venda com clareza.<br><em>Cresça com ritmo.</em></h1>
            <p>Clientes, produtos e faturação num espaço criado para transformar movimento em visão.</p>
        </div>
        <div class="story-metric"><span>▲</span><div><strong>Simples por natureza</strong><small>Inteligente por design</small></div></div>
        <div class="orb orb-one"></div><div class="orb orb-two"></div>
    </section>
    <section class="login-panel">
        <form method="post" action="<?= url('/login') ?>" class="login-form">
            <?= csrf_field() ?>
            <div class="mobile-brand"><span class="brand-mark">G</span><strong>G-Venda</strong></div>
            <p class="eyebrow">Acesso seguro</p>
            <h2>Bem-vindo de volta</h2>
            <p class="muted">Entre para continuar no seu centro de vendas.</p>
            <?php if ($error): ?><div class="alert alert-error"><span>!</span><?= e($error) ?></div><?php endif; ?>
            <label class="field"><span>E-mail</span><input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="nome@empresa.ao" required autofocus></label>
            <label class="field"><span>Palavra-passe</span><div class="password-field"><input id="password" type="password" name="password" placeholder="••••••••" required><button type="button" data-password-toggle>Ver</button></div></label>
            <button class="button button-primary button-large button-block" type="submit">Entrar no G-Venda <span>→</span></button>
            <small class="login-help">Acesso protegido por sessão e encriptação de credenciais.</small>
        </form>
    </section>
</main>
