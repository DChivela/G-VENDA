<div class="page-toolbar">
    <form class="search-box" method="get"><span>⌕</span><input name="q" value="<?= e($search) ?>" placeholder="Pesquisar documento ou cliente..."><button>Pesquisar</button></form>
    <a class="button button-primary" href="<?= url('/sales/create') ?>">＋ Emitir fatura</a>
</div>
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Documentos emitidos</p><h3><?= count($sales) ?> venda<?= count($sales) === 1 ? '' : 's' ?></h3></div></div>
    <?php if ($sales): ?>
    <div class="table-wrap"><table><thead><tr><th>Documento</th><th>Cliente</th><th>Emitido por</th><th>Data</th><th>Estado</th><th class="text-right">Total</th><th></th></tr></thead><tbody>
    <?php foreach ($sales as $sale): ?><tr><td><a class="invoice-link" href="<?= url('/sales/' . $sale['id']) ?>"><?= e($sale['invoice_number']) ?></a></td><td><?= e($sale['client_name']) ?></td><td><?= e($sale['user_name']) ?></td><td><?= e(date('d/m/Y H:i', strtotime($sale['issued_at']))) ?></td><td><span class="status <?= $sale['status'] === 'issued' ? 'active' : 'inactive' ?>"><?= $sale['status'] === 'issued' ? 'Emitida' : 'Anulada' ?></span></td><td class="text-right amount"><?= money($sale['total']) ?></td><td><a class="icon-link" href="<?= url('/sales/' . $sale['id']) ?>">→</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php else: ?><div class="empty-state"><span>↗</span><h4>Ainda não existem vendas</h4><p>Emita a primeira fatura e veja-a aparecer aqui.</p><a class="button button-primary" href="<?= url('/sales/create') ?>">Emitir fatura</a></div><?php endif; ?>
</section>

