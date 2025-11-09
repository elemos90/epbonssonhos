<div class="page-header">
    <h1 class="page-title"><?= icon('calendar', 28, 'icon-title') ?> Eventos</h1>
    <a href="<?= $url('/admin/eventos/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo Evento
    </a>
</div>

<div class="card">
    <?php if (empty($events)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <h3>Nenhum evento cadastrado</h3>
            <p>Comece criando o primeiro evento</p>
            <a href="<?= $url('/admin/eventos/criar') ?>" class="btn btn-primary">Criar Evento</a>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Data</th>
                    <th>Local</th>
                    <th>Categoria</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                <tr>
                    <td><strong><?= $e($event['title']) ?></strong></td>
                    <td><?= $formatDateTime($event['starts_at']) ?></td>
                    <td><?= $e($event['location'] ?? '-') ?></td>
                    <td><?= $e($event['category'] ?? '-') ?></td>
                    <td>
                        <span class="badge badge-<?= $event['status'] === 'published' ? 'success' : 'secondary' ?>">
                            <?= $e(ucfirst($event['status'])) ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= $url("/admin/eventos/{$event['id']}/editar") ?>" class="btn btn-sm btn-warning" title="Editar">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="<?= $url("/admin/eventos/{$event['id']}/deletar") ?>" style="display: inline;" onsubmit="return confirm('Tem certeza?')">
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
