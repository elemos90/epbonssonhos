<div class="page-header">
    <h1 class="page-title">➕ Novo Evento</h1>
    <a href="<?= $url('/admin/eventos') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url('/admin/eventos') ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título do Evento</label>
                <input type="text" name="title" class="form-control" value="<?= $old('title') ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="description" class="form-control" rows="4"><?= $old('description') ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Data/Hora Início</label>
                    <input type="datetime-local" name="starts_at" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Data/Hora Fim</label>
                    <input type="datetime-local" name="ends_at" class="form-control" required>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Local</label>
                    <input type="text" name="location" class="form-control" placeholder="Ex: Auditório Principal">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select name="category" class="form-control">
                        <option value="academico">Acadêmico</option>
                        <option value="cultural">Cultural</option>
                        <option value="desportivo">Desportivo</option>
                        <option value="institucional">Institucional</option>
                        <option value="feriado">Feriado</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="published">Publicado</option>
                        <option value="draft">Rascunho</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="all_day" value="1">
                    <span>Evento de dia inteiro</span>
                </label>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/eventos') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Criar Evento</button>
    </div>
</form>
