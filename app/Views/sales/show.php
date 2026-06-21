<div class="invoice-actions no-print">
    <div><a class="back-link" href="<?= url('/sales') ?>">← Voltar às vendas</a><p>Documento emitido e stock atualizado.</p></div>
    <div><a class="button button-ghost" target="_blank" href="<?= url('/sales/' . $sale['id'] . '/print') ?>">▣ Pré-visualizar</a><a class="button button-primary" target="_blank" href="<?= url('/sales/' . $sale['id'] . '/print') ?>">Imprimir / PDF</a></div>
</div>
<div class="invoice-frame">
    <?php require ROOT_PATH . '/app/Views/sales/_invoice.php'; ?>
</div>

