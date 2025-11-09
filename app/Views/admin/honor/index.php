<div class="page-header">
    <h1 class="page-title">⭐ Quadro de Honra</h1>
    <a href="<?= $url('/admin/quadro-honra/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Adicionar Aluno
    </a>
</div>

<div class="card">
    <?php if (empty($honors)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
            </svg>
            <h3>Nenhum aluno no quadro de honra</h3>
            <p>Comece adicionando os alunos de destaque</p>
            <a href="<?= $url('/admin/quadro-honra/criar') ?>" class="btn btn-primary">Adicionar Aluno</a>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Aluno</th>
                <th>Nível/Classe</th>
                <th>Período</th>
                <th>Distinção</th>
                <th>Média</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($honors as $honor): ?>
            <tr>
                <td><strong><?= $e($honor['student_name']) ?></strong></td>
                <td><?= $e($honor['level']) ?> - <?= $e($honor['class']) ?><?= $honor['group_code'] ? ' ' . $e($honor['group_code']) : '' ?></td>
                <td><?= $e($honor['period']) ?> / <?= $e($honor['year']) ?></td>
                <td>
                    <span class="badge badge-<?= $honor['distinction'] === 'academico' ? 'primary' : ($honor['distinction'] === 'civico' ? 'success' : ($honor['distinction'] === 'desporto' ? 'warning' : 'info')) ?>">
                        <?= $e(ucfirst($honor['distinction'])) ?>
                    </span>
                </td>
                <td><?= $honor['average'] ? number_format($honor['average'], 1) : '-' ?></td>
                <td>
                    <span class="badge badge-<?= $honor['status'] === 'published' ? 'success' : 'gray' ?>">
                        <?= $e(ucfirst($honor['status'])) ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="<?= $url("/admin/quadro-honra/{$honor['id']}/editar") ?>" class="btn btn-sm btn-warning" title="Editar">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <form method="POST" action="<?= $url("/admin/quadro-honra/{$honor['id']}/deletar") ?>" style="display: inline;" onsubmit="return confirm('Tem certeza?')">
                            <?= $csrf() ?>
                            <button type="submit" class="btn btn-sm btn-danger" title="Deletar">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
