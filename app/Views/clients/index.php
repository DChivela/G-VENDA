<?php use App\Core\Auth; ?>
<div class="page-toolbar">
    <form class="search-box" method="get"><span>⌕</span><input name="q" value="<?= e($search) ?>" placeholder="Pesquisar nome, NIF, telefone..."><button>Pesquisar</button></form>
    <a class="button button-primary" href="<?= url('/clients/create') ?>">＋ Adicionar cliente</a>
</div>
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Base comercial</p><h3><?= count($clients) ?> cliente<?= count($clients) === 1 ? '' : 's' ?></h3></div></div>
    <?php if ($clients): ?>
    <div class="table-wrap"><table><thead><tr><th>Cliente</th><th>NIF</th><th>Contacto</th><th>Localização</th><th class="text-right">Ações</th></tr></thead><tbody>
    <?php foreach ($clients as $client): ?>
        <tr><td><div class="entity-cell"><span class="entity-avatar"><?= e(mb_strtoupper(mb_substr($client['name'], 0, 1))) ?></span><div><strong><?= e($client['name']) ?></strong><small><?= e($client['email'] ?: 'Sem e-mail') ?></small></div></div></td><td><span class="mono"><?= e($client['nif'] ?: '—') ?></span></td><td><?= e($client['phone'] ?: '—') ?></td><td><?= e($client['address'] ?: '—') ?></td><td><div class="row-actions"><a href="<?= url('/clients/' . $client['id'] . '/edit') ?>">Editar</a><?php if (Auth::isAdmin()): ?><form method="post" action="<?= url('/clients/' . $client['id']) ?>" data-confirm="Eliminar este cliente?"><?= csrf_field() ?><?= method_field('DELETE') ?><button class="danger-link">Eliminar</button></form><?php endif; ?></div></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php else: ?><div class="empty-state"><span>◎</span><h4>Nenhum cliente encontrado</h4><p>Crie o primeiro registo ou ajuste a pesquisa.</p><a class="button button-primary" href="<?= url('/clients/create') ?>">Adicionar cliente</a></div><?php endif; ?>
</section>

