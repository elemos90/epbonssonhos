<div class="page-header">
    <h1 class="page-title"><?= icon('megaphone', 28, 'icon-title') ?> Avisos e Circulares</h1>
    <a href="<?= $url('/admin/avisos/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo Aviso
    </a>
</div>

<div class="card">
    <?php if (empty($notices)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <h3>Nenhum aviso cadastrado</h3>
            <p>Comece criando o primeiro aviso ou circular</p>
            <a href="<?= $url('/admin/avisos/criar') ?>" class="btn btn-primary">Criar Aviso</a>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Nível</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notices as $notice): ?>
                <tr>
                    <td>
                        <strong><?= $e($notice['title']) ?></strong>
                        <?php if ($notice['summary']): ?>
                        <br><small class="text-muted"><?= $e(substr($notice['summary'], 0, 100)) ?>...</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?= $notice['type'] === 'aviso' ? 'info' : ($notice['type'] === 'circular' ? 'warning' : 'success') ?>">
                            <?= $e(ucfirst($notice['type'])) ?>
                        </span>
                    </td>
                    <td><?= $e($notice['level'] ?? 'Todos') ?></td>
                    <td>
                        <span class="badge badge-<?= $notice['status'] === 'published' ? 'success' : ($notice['status'] === 'review' ? 'warning' : 'secondary') ?>">
                            <?= $e(ucfirst($notice['status'])) ?>
                        </span>
                    </td>
                    <td><?= $formatDate($notice['created_at'], 'd/m/Y H:i') ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= $url("/avisos/{$notice['id']}") ?>" class="btn btn-sm btn-info" title="Ver" target="_blank">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a href="<?= $url("/admin/avisos/{$notice['id']}/editar") ?>" class="btn btn-sm btn-warning" title="Editar">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="<?= $url("/admin/avisos/{$notice['id']}/deletar") ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja deletar este aviso?')">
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
