<div class="page-header">
    <h1 class="page-title">➕ Novo Docente</h1>
    <a href="<?= $url('/admin/docentes') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url('/admin/docentes') ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome Completo</label>
                <input type="text" name="name" class="form-control" required autofocus>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Função</label>
                    <select name="role" class="form-control" required>
                        <option value="docente">Docente</option>
                        <option value="coordenacao">Coordenação</option>
                        <option value="direcao">Direção</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Formação Acadêmica</label>
                    <input type="text" name="degree" class="form-control" placeholder="Ex: Licenciatura em Matemática">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Disciplinas (separadas por vírgula)</label>
                <input type="text" name="subjects" class="form-control" placeholder="Ex: Matemática, Física, Química">
                <small class="form-help">Digite as disciplinas separadas por vírgula</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Biografia/Apresentação</label>
                <textarea name="bio" class="form-control" rows="4"></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Horário de Atendimento</label>
                <input type="text" name="office_hours" class="form-control" placeholder="Ex: Seg-Sex, 14h-16h">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Ordem de Exibição</label>
                    <input type="number" name="order_position" class="form-control" value="0">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Ativo</option>
                        <option value="inactive">Inativo</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/docentes') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Adicionar Docente</button>
    </div>
</form>
