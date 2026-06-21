<?php
$errors = flash('errors') ?? [];
$old = flash('old') ?? ($client ?? []);
$editing = $client !== null;
?>
<div class="form-page">
    <div class="form-intro"><a class="back-link" href="<?= url('/clients') ?>">← Voltar aos clientes</a><p>Guarde a informação essencial para identificar e contactar o cliente durante a faturação.</p></div>
    <form class="panel form-panel" method="post" action="<?= $editing ? url('/clients/' . $client['id']) : url('/clients') ?>">
        <?= csrf_field() ?><?= $editing ? method_field('PUT') : '' ?>
        <div class="form-section-heading"><span>01</span><div><h3>Identificação</h3><p>Dados fiscais e nome do cliente.</p></div></div>
        <div class="form-grid two">
            <label class="field"><span>Nome completo / Empresa *</span><input name="name" value="<?= e($old['name'] ?? '') ?>" required><small class="field-error"><?= e($errors['name'] ?? '') ?></small></label>
            <label class="field"><span>NIF</span><input name="nif" value="<?= e($old['nif'] ?? '') ?>" placeholder="Ex.: 5001234567"><small class="field-error"><?= e($errors['nif'] ?? '') ?></small></label>
        </div>
        <div class="form-section-heading"><span>02</span><div><h3>Contacto</h3><p>Como chegar a este cliente.</p></div></div>
        <div class="form-grid two">
            <label class="field"><span>E-mail</span><input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="cliente@empresa.ao"><small class="field-error"><?= e($errors['email'] ?? '') ?></small></label>
            <label class="field"><span>Telefone</span><input name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="+244 9xx xxx xxx"></label>
            <label class="field field-full"><span>Endereço</span><input name="address" value="<?= e($old['address'] ?? '') ?>" placeholder="Rua, município, província"></label>
        </div>
        <div class="form-actions"><a class="button button-ghost" href="<?= url('/clients') ?>">Cancelar</a><button class="button button-primary" type="submit"><?= $editing ? 'Guardar alterações' : 'Criar cliente' ?> <span>→</span></button></div>
    </form>
</div>

