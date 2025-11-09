<div class="page-header">
    <h1 class="page-title">📊 Dashboard</h1>
</div>

<div class="welcome-section">
    <h2>👋 Bem-vindo, <?= $e($_SESSION['user_name']) ?>!</h2>
    <p>Visão geral do sistema e estatísticas</p>
</div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Total de Avisos</div>
                            <div class="stat-value"><?= $stats['total_notices'] ?? 0 ?></div>
                        </div>
                        <div class="stat-icon primary">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Próximos Eventos</div>
                            <div class="stat-value"><?= $stats['upcoming_events'] ?? 0 ?></div>
                        </div>
                        <div class="stat-icon success">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Quadro de Honra</div>
                            <div class="stat-value"><?= $stats['honor_students'] ?? 0 ?></div>
                        </div>
                        <div class="stat-icon warning">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Docentes Ativos</div>
                            <div class="stat-value"><?= $stats['active_teachers'] ?? 0 ?></div>
                        </div>
                        <div class="stat-icon secondary">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                    </div>
                </div>
            </div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚡ Ações Rápidas</h2>
    </div>
    <div class="card-body" style="padding: 1.5rem;">
        <div class="flex gap-3" style="flex-wrap: wrap;">
            <a href="<?= $url('/admin/avisos/criar') ?>" class="btn btn-primary">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Novo Aviso
            </a>
            <a href="<?= $url('/admin/eventos/criar') ?>" class="btn btn-success">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
                Novo Evento
            </a>
            <a href="<?= $url('/admin/quadro-honra/criar') ?>" class="btn btn-warning">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                Adicionar ao Quadro de Honra
            </a>
            <a href="<?= $url('/admin/docentes/criar') ?>" class="btn btn-outline">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                Adicionar Docente
            </a>
        </div>
    </div>
</div>
