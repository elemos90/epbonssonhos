<div class="page-header">
    <h1 class="page-title"><?= icon('pencil', 28, 'icon-title') ?> Editar Quadro de Honra</h1>
    <a href="<?= $url('/admin/quadro-honra') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="POST" action="<?= $url("/admin/quadro-honra/{$honor['id']}") ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome do Aluno</label>
                <input type="text" name="student_name" class="form-control" value="<?= $e($honor['student_name']) ?>" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Nível</label>
                    <select name="level" class="form-control" required>
                        <option value="Pre" <?= $honor['level'] === 'Pre' ? 'selected' : '' ?>>Pré-Escolar</option>
                        <option value="EP1" <?= $honor['level'] === 'EP1' ? 'selected' : '' ?>>EP1</option>
                        <option value="EP2" <?= $honor['level'] === 'EP2' ? 'selected' : '' ?>>EP2</option>
                        <option value="ESG1" <?= $honor['level'] === 'ESG1' ? 'selected' : '' ?>>ESG1</option>
                        <option value="ESG2" <?= $honor['level'] === 'ESG2' ? 'selected' : '' ?>>ESG2</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Classe</label>
                    <input type="text" name="class" class="form-control" value="<?= $e($honor['class']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Turma</label>
                    <input type="text" name="group_code" class="form-control" value="<?= $e($honor['group_code']) ?>">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Período</label>
                    <select name="period" class="form-control" required>
                        <option value="1T" <?= $honor['period'] === '1T' ? 'selected' : '' ?>>1º Trimestre</option>
                        <option value="2T" <?= $honor['period'] === '2T' ? 'selected' : '' ?>>2º Trimestre</option>
                        <option value="3T" <?= $honor['period'] === '3T' ? 'selected' : '' ?>>3º Trimestre</option>
                        <option value="Anual" <?= $honor['period'] === 'Anual' ? 'selected' : '' ?>>Anual</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Ano</label>
                    <input type="number" name="year" class="form-control" value="<?= $honor['year'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Média</label>
                    <input type="number" step="0.1" name="average" class="form-control" value="<?= $honor['average'] ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Distinção</label>
                <select name="distinction" class="form-control" required>
                    <option value="academico" <?= $honor['distinction'] === 'academico' ? 'selected' : '' ?>>Mérito Acadêmico</option>
                    <option value="civico" <?= $honor['distinction'] === 'civico' ? 'selected' : '' ?>>Comportamento Cívico</option>
                    <option value="desporto" <?= $honor['distinction'] === 'desporto' ? 'selected' : '' ?>>Destaque Desportivo</option>
                    <option value="artes" <?= $honor['distinction'] === 'artes' ? 'selected' : '' ?>>Destaque Artístico</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Observações</label>
                <textarea name="notes" class="form-control" rows="3"><?= $e($honor['notes']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="draft" <?= $honor['status'] === 'draft' ? 'selected' : '' ?>>Rascunho</option>
                    <option value="published" <?= $honor['status'] === 'published' ? 'selected' : '' ?>>Publicado</option>
                </select>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="consent" value="1" <?= $honor['consent'] ? 'checked' : '' ?>>
                    <span>Autorização do encarregado obtida (RGPD)</span>
                </label>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/quadro-honra') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>
</form>
