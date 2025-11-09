<div class="page-header">
    <h1 class="page-title">➕ Novo Aviso</h1>
    <a href="<?= $url('/admin/avisos') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url('/admin/avisos') ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Informações do Aviso</h2>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título</label>
                <input type="text" name="title" class="form-control" value="<?= $old('title') ?>" required autofocus>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Tipo</label>
                    <select name="type" class="form-control" required>
                        <option value="aviso">Aviso</option>
                        <option value="circular">Circular</option>
                        <option value="evento">Evento</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="draft">Rascunho</option>
                        <option value="review">Em Revisão</option>
                        <option value="published">Publicado</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Resumo</label>
                <textarea name="summary" class="form-control" rows="3"><?= $old('summary') ?></textarea>
                <small class="form-help">Breve descrição que aparecerá na listagem</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Conteúdo Completo</label>
                <textarea name="body" class="form-control" rows="8"><?= $old('body') ?></textarea>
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
                        <option value="Pre">Pré-Escolar</option>
                        <option value="EP1">EP1 (1ª-5ª)</option>
                        <option value="EP2">EP2 (6ª-7ª)</option>
                        <option value="ESG1">ESG1 (8ª-10ª)</option>
                        <option value="ESG2">ESG2 (11ª-12ª)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Classe</label>
                    <input type="text" name="class" class="form-control" placeholder="Ex: 5ª, 10ª">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Turma</label>
                    <input type="text" name="group_code" class="form-control" placeholder="Ex: A, B, C">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Data de Expiração</label>
                <input type="datetime-local" name="expires_at" class="form-control">
                <small class="form-help">Deixe em branco para não expirar</small>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/avisos') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Criar Aviso
        </button>
    </div>
</form>
