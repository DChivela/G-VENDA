<div class="page-toolbar">
    <form class="search-box" method="get"><span>⌕</span><input name="q" value="<?= e($search) ?>" placeholder="Pesquisar nome ou e-mail..."><button>Pesquisar</button></form>
    <a class="button button-primary" href="<?= url('/users/create') ?>">＋ Adicionar utilizador</a>
</div>
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Equipa</p><h3><?= count($users) ?> utilizador<?= count($users) === 1 ? '' : 'es' ?></h3></div></div>
    <div class="table-wrap"><table><thead><tr><th>Utilizador</th><th>Perfil</th><th>Estado</th><th>Desde</th><th class="text-right">Ações</th></tr></thead><tbody>
    <?php foreach ($users as $user): ?><tr><td><div class="entity-cell"><span class="entity-avatar user"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span><div><strong><?= e($user['name']) ?></strong><small><?= e($user['email']) ?></small></div></div></td><td><span class="role-pill <?= e($user['role']) ?>"><?= $user['role'] === 'admin' ? 'Administrador' : 'Operador' ?></span></td><td><span class="status <?= $user['active'] ? 'active' : 'inactive' ?>"><?= $user['active'] ? 'Ativo' : 'Inativo' ?></span></td><td><?= e(date('d/m/Y', strtotime($user['created_at']))) ?></td><td><div class="row-actions"><a href="<?= url('/users/' . $user['id'] . '/edit') ?>">Editar</a><form method="post" action="<?= url('/users/' . $user['id']) ?>" data-confirm="Eliminar este utilizador?"><?= csrf_field() ?><?= method_field('DELETE') ?><button class="danger-link">Eliminar</button></form></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>

