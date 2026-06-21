<?php
$errors = flash('errors') ?? [];
$old = flash('old') ?? ($editingUser ?? []);
$editing = $editingUser !== null;
?>
<div class="form-page">
    <div class="form-intro"><a class="back-link" href="<?= url('/users') ?>">← Voltar aos utilizadores</a><p>Administradores gerem toda a plataforma; operadores cuidam de clientes e vendas.</p></div>
    <form class="panel form-panel" method="post" action="<?= $editing ? url('/users/' . $editingUser['id']) : url('/users') ?>">
        <?= csrf_field() ?><?= $editing ? method_field('PUT') : '' ?>
        <div class="form-section-heading"><span>01</span><div><h3>Conta</h3><p>Identidade e credenciais de acesso.</p></div></div>
        <div class="form-grid two">
            <label class="field"><span>Nome *</span><input name="name" value="<?= e($old['name'] ?? '') ?>" required><small class="field-error"><?= e($errors['name'] ?? '') ?></small></label>
            <label class="field"><span>E-mail *</span><input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required><small class="field-error"><?= e($errors['email'] ?? '') ?></small></label>
            <label class="field"><span>Palavra-passe <?= $editing ? '(deixe vazia para manter)' : '*' ?></span><input type="password" name="password" <?= $editing ? '' : 'required' ?>><small class="field-error"><?= e($errors['password'] ?? '') ?></small></label>
            <label class="field"><span>Perfil *</span><select name="role" required><option value="normal" <?= ($old['role'] ?? '') === 'normal' ? 'selected' : '' ?>>Operador normal</option><option value="admin" <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option></select><small class="field-error"><?= e($errors['role'] ?? '') ?></small></label>
        </div>
        <label class="toggle-field"><input type="checkbox" name="active" value="1" <?= (int) ($old['active'] ?? 1) === 1 ? 'checked' : '' ?>><span></span><div><strong>Conta ativa</strong><small>Permite iniciar sessão no sistema</small></div></label>
        <div class="form-actions"><a class="button button-ghost" href="<?= url('/users') ?>">Cancelar</a><button class="button button-primary" type="submit"><?= $editing ? 'Guardar alterações' : 'Criar utilizador' ?> <span>→</span></button></div>
    </form>
</div>
