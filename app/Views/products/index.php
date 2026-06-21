<?php use App\Core\Auth; ?>
<div class="page-toolbar">
    <form class="search-box" method="get"><span>⌕</span><input name="q" value="<?= e($search) ?>" placeholder="Pesquisar produto ou SKU..."><button>Pesquisar</button></form>
    <?php if (Auth::isAdmin()): ?><a class="button button-primary" href="<?= url('/products/create') ?>">＋ Adicionar produto</a><?php endif; ?>
</div>
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Catálogo</p><h3><?= count($products) ?> produto<?= count($products) === 1 ? '' : 's' ?></h3></div><span class="legend"><i></i> Stock crítico ≤ 5</span></div>
    <?php if ($products): ?>
    <div class="table-wrap"><table><thead><tr><th>Produto</th><th>SKU</th><th class="text-right">Preço</th><th class="text-right">Stock</th><th>IVA</th><th>Estado</th><?php if (Auth::isAdmin()): ?><th class="text-right">Ações</th><?php endif; ?></tr></thead><tbody>
    <?php foreach ($products as $product): ?>
        <tr><td><div class="entity-cell"><span class="product-glyph">◇</span><div><strong><?= e($product['name']) ?></strong><small><?= e($product['description'] ?: 'Sem descrição') ?></small></div></div></td><td><span class="mono"><?= e($product['sku']) ?></span></td><td class="text-right amount"><?= money($product['price']) ?></td><td class="text-right"><span class="stock-pill <?= (float) $product['stock'] <= 5 ? 'low' : '' ?>"><?= e(number_format((float) $product['stock'], 2, ',', '.')) ?></span></td><td><?= e(number_format((float) $product['tax_rate'], 2, ',', '.')) ?>%</td><td><span class="status <?= $product['active'] ? 'active' : 'inactive' ?>"><?= $product['active'] ? 'Ativo' : 'Inativo' ?></span></td><?php if (Auth::isAdmin()): ?><td><div class="row-actions"><a href="<?= url('/products/' . $product['id'] . '/edit') ?>">Editar</a><form method="post" action="<?= url('/products/' . $product['id']) ?>" data-confirm="Eliminar este produto?"><?= csrf_field() ?><?= method_field('DELETE') ?><button class="danger-link">Eliminar</button></form></div></td><?php endif; ?></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php else: ?><div class="empty-state"><span>◇</span><h4>Catálogo vazio</h4><p>Adicione produtos para começar a emitir vendas.</p><?php if (Auth::isAdmin()): ?><a class="button button-primary" href="<?= url('/products/create') ?>">Adicionar produto</a><?php endif; ?></div><?php endif; ?>
</section>

