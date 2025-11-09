<div class="page-header">
    <h1 class="page-title"><?= icon('pencil', 28, 'icon-title') ?> Editar Utilizador</h1>
    <a href="<?= $url('/admin/utilizadores') ?>" class="btn btn-outline">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Voltar
    </a>
</div>

<form method="POST" action="<?= $url("/admin/utilizadores/{$user['id']}") ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome Completo</label>
                <input type="text" name="name" class="form-control <?= $hasError('name') ? 'is-invalid' : '' ?>" value="<?= $e($user['name']) ?>" required>
                <?php if ($error('name')): ?>
                    <div class="form-error"><?= $e($error('name')) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Email</label>
                <input type="email" name="email" class="form-control <?= $hasError('email') ? 'is-invalid' : '' ?>" value="<?= $e($user['email']) ?>" required>
                <?php if ($error('email')): ?>
                    <div class="form-error"><?= $e($error('email')) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Função</label>
                <select name="role" class="form-control" required>
                    <option value="direcao" <?= $user['role'] === 'direcao' ? 'selected' : '' ?>>Direção</option>
                    <option value="coordenacao" <?= $user['role'] === 'coordenacao' ? 'selected' : '' ?>>Coordenação</option>
                    <option value="secretaria" <?= $user['role'] === 'secretaria' ? 'selected' : '' ?>>Secretaria</option>
                    <option value="docente" <?= $user['role'] === 'docente' ? 'selected' : '' ?>>Docente</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nova Senha</label>
                <input type="password" name="password" class="form-control" placeholder="Deixe em branco para não alterar">
                <small class="form-help">Mínimo 8 caracteres. Deixe em branco para manter a senha atual.</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Ativo</option>
                    <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inativo</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/utilizadores') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Salvar Alterações
        </button>
    </div>
</form>
