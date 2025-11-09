<div class="page-header">
    <h1 class="page-title">📋 Logs de Auditoria</h1>
</div>

<div class="card">
    <?php if (empty($logs)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <h3>Nenhum log de auditoria</h3>
            <p>As ações dos utilizadores serão registadas aqui</p>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Data/Hora</th>
                <th>Utilizador</th>
                <th>Ação</th>
                <th>Tabela</th>
                <th>Descrição</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><small><?= $formatDateTime($log['created_at']) ?></small></td>
                <td><small><?= $log['user_id'] ? 'ID: ' . $log['user_id'] : 'Sistema' ?></small></td>
                <td>
                    <span class="badge badge-<?= $log['action'] === 'created' ? 'success' : ($log['action'] === 'updated' ? 'info' : ($log['action'] === 'deleted' ? 'error' : 'gray')) ?>">
                        <?= $e(ucfirst($log['action'])) ?>
                    </span>
                </td>
                <td><code><?= $e($log['table_name']) ?></code></td>
                <td><small><?= $e($log['description'] ?? '-') ?></small></td>
                <td><small><?= $e($log['ip_address'] ?? '-') ?></small></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
