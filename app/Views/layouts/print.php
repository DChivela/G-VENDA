<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= url('/assets/css/app.css') ?>">
</head>
<body class="print-body">
    <div class="print-toolbar no-print">
        <a class="button button-ghost" href="<?= url('/sales/' . $sale['id']) ?>">← Voltar</a>
        <button class="button button-primary" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <?= $content ?>
</body>
</html>

