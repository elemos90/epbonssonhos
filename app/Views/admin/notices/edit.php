<div class="page-header">
    <h1 class="page-title"><?= icon('pencil', 28, 'icon-title') ?> Editar Aviso</h1>
    <a href="<?= $url('/admin/avisos') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url("/admin/avisos/{$notice['id']}") ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Informações do Aviso</h2>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título</label>
                <input type="text" name="title" class="form-control" value="<?= $e($notice['title']) ?>" required autofocus>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Tipo</label>
                    <select name="type" class="form-control" required>
                        <option value="aviso" <?= $notice['type'] === 'aviso' ? 'selected' : '' ?>>Aviso</option>
                        <option value="circular" <?= $notice['type'] === 'circular' ? 'selected' : '' ?>>Circular</option>
                        <option value="evento" <?= $notice['type'] === 'evento' ? 'selected' : '' ?>>Evento</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="draft" <?= $notice['status'] === 'draft' ? 'selected' : '' ?>>Rascunho</option>
                        <option value="review" <?= $notice['status'] === 'review' ? 'selected' : '' ?>>Em Revisão</option>
                        <option value="published" <?= $notice['status'] === 'published' ? 'selected' : '' ?>>Publicado</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Resumo</label>
                <textarea name="summary" class="form-control" rows="3"><?= $e($notice['summary']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Conteúdo Completo</label>
                <textarea name="body" class="form-control" rows="8"><?= $e($notice['body']) ?></textarea>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Destinatários</h2>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Nível</label>
                    <select name="level" class="form-control">
                        <option value="">Todos</option>
                        <option value="Pre" <?= $notice['level'] === 'Pre' ? 'selected' : '' ?>>Pré-Escolar</option>
                        <option value="EP1" <?= $notice['level'] === 'EP1' ? 'selected' : '' ?>>EP1 (1ª-5ª)</option>
                        <option value="EP2" <?= $notice['level'] === 'EP2' ? 'selected' : '' ?>>EP2 (6ª-7ª)</option>
                        <option value="ESG1" <?= $notice['level'] === 'ESG1' ? 'selected' : '' ?>>ESG1 (8ª-10ª)</option>
                        <option value="ESG2" <?= $notice['level'] === 'ESG2' ? 'selected' : '' ?>>ESG2 (11ª-12ª)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Classe</label>
                    <input type="text" name="class" class="form-control" value="<?= $e($notice['class']) ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Turma</label>
                    <input type="text" name="group_code" class="form-control" value="<?= $e($notice['group_code']) ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Data de Expiração</label>
                <input type="datetime-local" name="expires_at" class="form-control" value="<?= $notice['expires_at'] ? date('Y-m-d\TH:i', strtotime($notice['expires_at'])) : '' ?>">
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/avisos') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/></svg>
            Salvar Alterações
        </button>
    </div>
</form>
