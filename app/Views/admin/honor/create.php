<div class="page-header">
    <h1 class="page-title">➕ Adicionar ao Quadro de Honra</h1>
    <a href="<?= $url('/admin/quadro-honra') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url('/admin/quadro-honra') ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome do Aluno</label>
                <input type="text" name="student_name" class="form-control" required autofocus>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Nível</label>
                    <select name="level" class="form-control" required>
                        <option value="Pre">Pré-Escolar</option>
                        <option value="EP1">EP1</option>
                        <option value="EP2">EP2</option>
                        <option value="ESG1">ESG1</option>
                        <option value="ESG2">ESG2</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Classe</label>
                    <input type="text" name="class" class="form-control" placeholder="Ex: 5ª, 10ª" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Turma</label>
                    <input type="text" name="group_code" class="form-control" placeholder="Ex: A, B">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Período</label>
                    <select name="period" class="form-control" required>
                        <option value="1T">1º Trimestre</option>
                        <option value="2T">2º Trimestre</option>
                        <option value="3T">3º Trimestre</option>
                        <option value="Anual">Anual</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Ano</label>
                    <input type="number" name="year" class="form-control" value="<?= date('Y') ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Média</label>
                    <input type="number" step="0.1" name="average" class="form-control" placeholder="0.0">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Distinção</label>
                <select name="distinction" class="form-control" required>
                    <option value="academico">Mérito Acadêmico</option>
                    <option value="civico">Comportamento Cívico</option>
                    <option value="desporto">Destaque Desportivo</option>
                    <option value="artes">Destaque Artístico</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Observações</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="draft">Rascunho</option>
                    <option value="published">Publicado</option>
                </select>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>Autorização do encarregado obtida (RGPD)</span>
                </label>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/quadro-honra') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Adicionar ao Quadro</button>
    </div>
</form>
