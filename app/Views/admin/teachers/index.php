<div class="page-header">
    <h1 class="page-title"><?= icon('user-check', 28, 'icon-title') ?> Docentes</h1>
    <a href="<?= $url('/admin/docentes/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo Docente
    </a>
</div>

<div class="card">
    <?php if (empty($teachers)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
            <h3>Nenhum docente cadastrado</h3>
            <p>Comece adicionando os membros da equipe pedagógica</p>
            <a href="<?= $url('/admin/docentes/criar') ?>" class="btn btn-primary">Adicionar Docente</a>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Função</th>
                <th>Disciplinas</th>
                <th>Formação</th>
                <th>Contacto</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teachers as $teacher): ?>
            <?php
            $subjects = $teacher['subjects_json'] ? json_decode($teacher['subjects_json'], true) : [];
            $subjectsText = !empty($subjects) ? implode(', ', array_slice($subjects, 0, 3)) : '-';
            if (count($subjects) > 3) $subjectsText .= '...';
            ?>
            <tr>
                <td><strong><?= $e($teacher['name']) ?></strong></td>
                <td>
                    <span class="badge badge-<?= $teacher['role'] === 'direcao' ? 'primary' : ($teacher['role'] === 'coordenacao' ? 'warning' : 'info') ?>">
                        <?= $e(ucfirst($teacher['role'])) ?>
                    </span>
                </td>
                <td><small><?= $e($subjectsText) ?></small></td>
                <td><small><?= $e($teacher['degree'] ?? '-') ?></small></td>
                <td>
                    <?php if ($teacher['email']): ?>
                    <small><?= $e($teacher['email']) ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge badge-<?= $teacher['status'] === 'active' ? 'success' : 'gray' ?>">
                        <?= $e(ucfirst($teacher['status'])) ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="<?= $url("/admin/docentes/{$teacher['id']}/editar") ?>" class="btn btn-sm btn-warning" title="Editar">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <form method="POST" action="<?= $url("/admin/docentes/{$teacher['id']}/deletar") ?>" style="display: inline;" onsubmit="return confirm('Tem certeza?')">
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
