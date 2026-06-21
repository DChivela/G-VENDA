<div class="hero-strip">
    <div><span class="pulse-badge"><i></i> Sistema operacional</span><h2>Olá, <?= e(explode(' ', \App\Core\Auth::user()['name'])[0]) ?>.</h2><p>O seu negócio, traduzido em sinais simples.</p></div>
    <a class="button button-light" href="<?= url('/sales/create') ?>">Emitir fatura <span>↗</span></a>
</div>

<div class="stats-grid">
    <article class="stat-card accent"><div class="stat-icon">↗</div><span>Vendas hoje</span><strong><?= money($stats['today_total']) ?></strong><small>Movimento do dia</small></article>
    <article class="stat-card"><div class="stat-icon purple">◒</div><span>Receita do mês</span><strong><?= money($stats['month_total']) ?></strong><small><?= e(date('F Y')) ?></small></article>
    <article class="stat-card"><div class="stat-icon cyan">◎</div><span>Clientes</span><strong><?= e($stats['clients']) ?></strong><small>Na sua base comercial</small></article>
    <article class="stat-card"><div class="stat-icon amber">◇</div><span>Stock baixo</span><strong><?= e($stats['low_stock']) ?></strong><small>Produtos com 5 ou menos</small></article>
</div>

<div class="content-grid">
    <section class="panel panel-wide">
        <div class="panel-heading"><div><p class="eyebrow">Atividade</p><h3>Vendas recentes</h3></div><a class="text-link" href="<?= url('/sales') ?>">Ver todas →</a></div>
        <?php if ($stats['recent']): ?>
            <div class="table-wrap"><table><thead><tr><th>Documento</th><th>Cliente</th><th>Emissão</th><th class="text-right">Total</th></tr></thead><tbody>
            <?php foreach ($stats['recent'] as $sale): ?><tr><td><a class="invoice-link" href="<?= url('/sales/' . $sale['id']) ?>"><?= e($sale['invoice_number']) ?></a></td><td><?= e($sale['client_name']) ?></td><td><?= e(date('d/m/Y H:i', strtotime($sale['issued_at']))) ?></td><td class="text-right amount"><?= money($sale['total']) ?></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php else: ?>
            <div class="empty-state compact"><span>↗</span><h4>A primeira venda começa aqui</h4><p>Emita uma fatura para alimentar a sua visão comercial.</p></div>
        <?php endif; ?>
    </section>
    <aside class="panel quick-panel">
        <div class="panel-heading"><div><p class="eyebrow">Atalhos</p><h3>Ação rápida</h3></div></div>
        <a href="<?= url('/sales/create') ?>"><span class="quick-icon green">＋</span><div><strong>Nova venda</strong><small>Emitir documento</small></div><b>→</b></a>
        <a href="<?= url('/clients/create') ?>"><span class="quick-icon blue">◎</span><div><strong>Novo cliente</strong><small>Expandir a base</small></div><b>→</b></a>
        <?php if (\App\Core\Auth::isAdmin()): ?><a href="<?= url('/products/create') ?>"><span class="quick-icon purple">◇</span><div><strong>Novo produto</strong><small>Atualizar catálogo</small></div><b>→</b></a><?php endif; ?>
    </aside>
</div>

