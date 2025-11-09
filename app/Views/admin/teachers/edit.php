<div class="page-header">
    <h1 class="page-title"><?= icon('pencil', 28, 'icon-title') ?> Editar Docente</h1>
    <a href="<?= $url('/admin/docentes') ?>" class="btn btn-outline">Voltar</a>
</div>

<?php
$subjects = $teacher['subjects_json'] ? json_decode($teacher['subjects_json'], true) : [];
$subjectsStr = implode(', ', $subjects);
?>

<form method="POST" action="<?= $url("/admin/docentes/{$teacher['id']}") ?>">
    <?= $csrf() ?>
    
    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Nome Completo</label>
                <input type="text" name="name" class="form-control" value="<?= $e($teacher['name']) ?>" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Função</label>
                    <select name="role" class="form-control" required>
                        <option value="docente" <?= $teacher['role'] === 'docente' ? 'selected' : '' ?>>Docente</option>
                        <option value="coordenacao" <?= $teacher['role'] === 'coordenacao' ? 'selected' : '' ?>>Coordenação</option>
                        <option value="direcao" <?= $teacher['role'] === 'direcao' ? 'selected' : '' ?>>Direção</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Formação Acadêmica</label>
                    <input type="text" name="degree" class="form-control" value="<?= $e($teacher['degree']) ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Disciplinas (separadas por vírgula)</label>
                <input type="text" name="subjects" class="form-control" value="<?= $e($subjectsStr) ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Biografia/Apresentação</label>
                <textarea name="bio" class="form-control" rows="4"><?= $e($teacher['bio']) ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $e($teacher['email']) ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" class="form-control" value="<?= $e($teacher['phone']) ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Horário de Atendimento</label>
                <input type="text" name="office_hours" class="form-control" value="<?= $e($teacher['office_hours']) ?>">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Ordem de Exibição</label>
                    <input type="number" name="order_position" class="form-control" value="<?= $teacher['order_position'] ?? 0 ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active" <?= $teacher['status'] === 'active' ? 'selected' : '' ?>>Ativo</option>
                        <option value="inactive" <?= $teacher['status'] === 'inactive' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/docentes') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>
</form>
