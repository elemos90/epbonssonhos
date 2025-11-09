<div class="page-header">
    <h1 class="page-title">➕ Novo Utilizador</h1>
    <a href="<?= $url('/admin/utilizadores') ?>" class="btn btn-outline">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Voltar
    </a>
</div>

<form method="POST" action="<?= $url('/admin/utilizadores') ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome Completo</label>
                <input type="text" name="name" class="form-control <?= $hasError('name') ? 'is-invalid' : '' ?>" value="<?= $old('name') ?>" required autofocus>
                <?php if ($error('name')): ?>
                    <div class="form-error"><?= $e($error('name')) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Email</label>
                <input type="email" name="email" class="form-control <?= $hasError('email') ? 'is-invalid' : '' ?>" value="<?= $old('email') ?>" required>
                <?php if ($error('email')): ?>
                    <div class="form-error"><?= $e($error('email')) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Função</label>
                <select name="role" class="form-control" required>
                    <option value="">Selecione...</option>
                    <option value="direcao">Direção</option>
                    <option value="coordenacao">Coordenação</option>
                    <option value="secretaria">Secretaria</option>
                    <option value="docente">Docente</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Senha</label>
                <input type="password" name="password" class="form-control <?= $hasError('password') ? 'is-invalid' : '' ?>" required>
                <small class="form-help">Mínimo 8 caracteres</small>
                <?php if ($error('password')): ?>
                    <div class="form-error"><?= $e($error('password')) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active">Ativo</option>
                    <option value="inactive">Inativo</option>
                </select>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="force_password_change" value="1" checked>
                    <span>Forçar troca de senha no primeiro login</span>
                </label>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/utilizadores') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Criar Utilizador
        </button>
    </div>
</form>
