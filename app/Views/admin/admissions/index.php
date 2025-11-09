<div class="page-header">
    <h1 class="page-title">📝 Pedidos de Admissão</h1>
</div>

<div class="card">
    <?php if (empty($admissions)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <h3>Nenhum pedido de admissão</h3>
            <p>Os pedidos recebidos através do formulário do site aparecerão aqui</p>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Aluno</th>
                <th>Encarregado</th>
                <th>Nível</th>
                <th>Contacto</th>
                <th>Data</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admissions as $admission): ?>
            <tr>
                <td>
                    <strong><?= $e($admission['student_name']) ?></strong><br>
                    <small><?= $formatDate($admission['student_birthdate']) ?></small>
                </td>
                <td><?= $e($admission['parent_name']) ?></td>
                <td>
                    <span class="badge badge-info">
                        <?= $e($admission['level_interested']) ?>
                        <?= $admission['class_interested'] ? ' - ' . $e($admission['class_interested']) : '' ?>
                    </span>
                </td>
                <td>
                    <small>
                        <?= $e($admission['parent_email']) ?><br>
                        <?= $e($admission['parent_phone']) ?>
                    </small>
                </td>
                <td><?= $formatDateTime($admission['created_at']) ?></td>
                <td>
                    <span class="badge badge-<?= $admission['status'] === 'pending' ? 'warning' : ($admission['status'] === 'contacted' ? 'info' : ($admission['status'] === 'enrolled' ? 'success' : 'error')) ?>">
                        <?= $admission['status'] === 'pending' ? 'Pendente' : ($admission['status'] === 'contacted' ? 'Contactado' : ($admission['status'] === 'enrolled' ? 'Matriculado' : 'Rejeitado')) ?>
                    </span>
                </td>
                <td>
                    <a href="<?= $url("/admin/admissoes/{$admission['id']}") ?>" class="btn btn-sm btn-info" title="Ver detalhes">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
