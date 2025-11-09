<div class="page-header">
    <h1 class="page-title"><?= icon('users', 28, 'icon-title') ?> Utilizadores</h1>
    <a href="<?= $url('/admin/utilizadores/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo Utilizador
    </a>
</div>

<div class="card">
    <?php if (empty($users)): ?>
    <div class="card-body">
        <div class="empty-state">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <line x1="20" y1="8" x2="20" y2="14"/>
                <line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            <h3>Nenhum utilizador cadastrado</h3>
            <p>Comece adicionando utilizadores do sistema</p>
            <a href="<?= $url('/admin/utilizadores/criar') ?>" class="btn btn-primary">Adicionar Utilizador</a>
        </div>
    </div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Função</th>
                <th>Último Acesso</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><strong><?= $e($user['name']) ?></strong></td>
                <td><?= $e($user['email']) ?></td>
                <td>
                    <span class="badge badge-<?= $user['role'] === 'direcao' ? 'primary' : ($user['role'] === 'coordenacao' ? 'warning' : 'info') ?>">
                        <?= $e(ucfirst($user['role'])) ?>
                    </span>
                </td>
                <td><?= $user['last_login'] ? $formatDateTime($user['last_login']) : 'Nunca' ?></td>
                <td>
                    <span class="badge badge-<?= $user['status'] === 'active' ? 'success' : 'gray' ?>">
                        <?= $user['status'] === 'active' ? 'Ativo' : 'Inativo' ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="<?= $url("/admin/utilizadores/{$user['id']}/editar") ?>" class="btn btn-sm btn-warning" title="Editar">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" action="<?= $url("/admin/utilizadores/{$user['id']}/deletar") ?>" style="display: inline;" onsubmit="return confirm('Tem certeza?')">
                            <?= $csrf() ?>
                            <button type="submit" class="btn btn-sm btn-danger" title="Deletar">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
