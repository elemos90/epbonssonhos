<div class="page-header">
    <h1 class="page-title"><?= icon('pencil', 28, 'icon-title') ?> Editar Evento</h1>
    <a href="<?= $url('/admin/eventos') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url("/admin/eventos/{$event['id']}") ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título do Evento</label>
                <input type="text" name="title" class="form-control" value="<?= $e($event['title']) ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="description" class="form-control" rows="4"><?= $e($event['description']) ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Data/Hora Início</label>
                    <input type="datetime-local" name="starts_at" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['starts_at'])) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Data/Hora Fim</label>
                    <input type="datetime-local" name="ends_at" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['ends_at'])) ?>" required>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Local</label>
                    <input type="text" name="location" class="form-control" value="<?= $e($event['location']) ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select name="category" class="form-control">
                        <option value="academico" <?= $event['category'] === 'academico' ? 'selected' : '' ?>>Acadêmico</option>
                        <option value="cultural" <?= $event['category'] === 'cultural' ? 'selected' : '' ?>>Cultural</option>
                        <option value="desportivo" <?= $event['category'] === 'desportivo' ? 'selected' : '' ?>>Desportivo</option>
                        <option value="institucional" <?= $event['category'] === 'institucional' ? 'selected' : '' ?>>Institucional</option>
                        <option value="feriado" <?= $event['category'] === 'feriado' ? 'selected' : '' ?>>Feriado</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="published" <?= $event['status'] === 'published' ? 'selected' : '' ?>>Publicado</option>
                        <option value="draft" <?= $event['status'] === 'draft' ? 'selected' : '' ?>>Rascunho</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="all_day" value="1" <?= $event['all_day'] ? 'checked' : '' ?>>
                    <span>Evento de dia inteiro</span>
                </label>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/eventos') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>
</form>
