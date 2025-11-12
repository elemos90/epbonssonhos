<!-- Hero Section -->
<section class="notices-hero">
    <div class="notices-hero-overlay"></div>
    <div class="container">
        <div class="notices-hero-content">
            <h1 class="notices-hero-title">Avisos e Circulares</h1>
            <p class="notices-hero-subtitle">Mantenha-se informado sobre os acontecimentos da escola</p>
        </div>
    </div>
</section>

<!-- Filters -->
<section class="section" style="padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container">
        <div class="filters-modern">
            <div class="filter-modern-group">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                <select id="typeFilter" class="filter-modern-select">
                    <option value="">Todos os Tipos</option>
                    <option value="aviso" <?= (isset($_GET['type']) && $_GET['type'] === 'aviso') ? 'selected' : '' ?>>Avisos</option>
                    <option value="circular" <?= (isset($_GET['type']) && $_GET['type'] === 'circular') ? 'selected' : '' ?>>Circulares</option>
                    <option value="evento" <?= (isset($_GET['type']) && $_GET['type'] === 'evento') ? 'selected' : '' ?>>Eventos</option>
                </select>
            </div>
            
            <div class="filter-modern-group">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <select id="levelFilter" class="filter-modern-select">
                    <option value="">Todos os Níveis</option>
                    <option value="Pre" <?= (isset($_GET['level']) && $_GET['level'] === 'Pre') ? 'selected' : '' ?>>Pré-Escolar</option>
                    <option value="EP1" <?= (isset($_GET['level']) && $_GET['level'] === 'EP1') ? 'selected' : '' ?>>EP1</option>
                    <option value="EP2" <?= (isset($_GET['level']) && $_GET['level'] === 'EP2') ? 'selected' : '' ?>>EP2</option>
                    <option value="ESG1" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG1') ? 'selected' : '' ?>>ESG1</option>
                    <option value="ESG2" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG2') ? 'selected' : '' ?>>ESG2</option>
                </select>
            </div>
            
            <button class="btn-filter-apply" onclick="applyFilters()" style="color: #ffffff !important; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff !important;">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span style="color: #ffffff !important;">Aplicar Filtros</span>
            </button>
        </div>
    </div>
</section>

<!-- Notices Grid -->
<section class="section pt-0">
    <div class="container">
        <?php if (!empty($notices)): ?>
            <div class="notices-grid-modern">
                <?php foreach ($notices as $notice): ?>
                    <article class="notice-card-modern">
                        <div class="notice-card-header">
                            <div class="notice-badges">
                                <span class="notice-badge-modern badge-<?= $e($notice['type']) ?>">
                                    <?php if ($notice['type'] === 'aviso'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                    <?php elseif ($notice['type'] === 'circular'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                    <?php endif; ?>
                                    <?= ucfirst($e($notice['type'])) ?>
                                </span>
                                <?php if (!empty($notice['level']) && $notice['level'] !== 'all'): ?>
                                    <span class="notice-level-modern"><?= $e($notice['level']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="notice-card-body">
                            <h3 class="notice-title-modern">
                                <a href="<?= $url('/avisos/' . $notice['id']) ?>"><?= $e($notice['title']) ?></a>
                            </h3>
                            
                            <?php if (!empty($notice['summary'])): ?>
                                <p class="notice-summary-modern"><?= $e($notice['summary']) ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="notice-card-footer">
                            <div class="notice-meta-modern">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <time><?= $formatDate($notice['published_at'] ?? $notice['created_at']) ?></time>
                            </div>
                            
                            <a href="<?= $url('/avisos/' . $notice['id']) ?>" class="notice-link-modern">
                                Ver detalhes
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                        
                        <?php if (!empty($notice['expires_at'])): ?>
                            <div class="notice-expires-modern">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                    <line x1="12" y1="9" x2="12" y2="13"></line>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                                Expira em: <?= $formatDate($notice['expires_at']) ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if (isset($totalPages) && $totalPages > 1): ?>
                <div class="pagination">
                    <?php $currentPage = $_GET['page'] ?? 1; ?>
                    
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?= $currentPage - 1 ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['level']) ? '&level=' . $_GET['level'] : '' ?>" class="pagination-link">← Anterior</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['level']) ? '&level=' . $_GET['level'] : '' ?>" 
                           class="pagination-link <?= $i == $currentPage ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?= $currentPage + 1 ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['level']) ? '&level=' . $_GET['level'] : '' ?>" class="pagination-link">Próxima →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state-modern">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <h3>Nenhum aviso encontrado</h3>
                <p>Não há avisos disponíveis no momento ou nenhum aviso corresponde aos filtros selecionados.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* ===== HERO SECTION ===== */
.notices-hero {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 3rem;
}

.notices-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    animation: heroFloat 20s ease-in-out infinite;
}

@keyframes heroFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.notices-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
}

.notices-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    max-width: 800px;
    margin: 0 auto;
}

.notices-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
    line-height: 1.2;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.notices-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    line-height: 1.6;
    opacity: 0.95;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== FILTERS MODERN ===== */
.filters-modern {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    background: white;
    padding: 1.5rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.filter-modern-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex: 1;
    min-width: 200px;
}

.filter-modern-group svg {
    color: var(--primary);
    flex-shrink: 0;
}

.filter-modern-select {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.9375rem;
    font-weight: 500;
    color: var(--gray-700);
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-modern-select:hover {
    border-color: var(--primary);
}

.filter-modern-select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-filter-apply {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.75rem;
    background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
    color: #ffffff !important;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-filter-apply:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    color: #ffffff !important;
}

.btn-filter-apply svg {
    flex-shrink: 0;
    stroke: #ffffff !important;
    color: #ffffff !important;
}

/* ===== NOTICES GRID MODERN ===== */
.notices-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

/* ===== NOTICE CARD MODERN ===== */
.notice-card-modern {
    background: white;
    border-radius: 16px;
    border: 1px solid var(--gray-100);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.notice-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--primary);
}

.notice-card-header {
    padding: 1.5rem 1.5rem 0;
}

.notice-badges {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.notice-badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.875rem;
    border-radius: 8px;
    font-size: 0.8125rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.notice-badge-modern.badge-aviso {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
}

.notice-badge-modern.badge-circular {
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
}

.notice-badge-modern.badge-evento {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
}

.notice-level-modern {
    display: inline-block;
    padding: 0.5rem 0.875rem;
    background: var(--gray-100);
    color: var(--gray-700);
    border-radius: 8px;
    font-size: 0.8125rem;
    font-weight: 700;
}

.notice-card-body {
    padding: 1.5rem;
    flex: 1;
}

.notice-title-modern {
    font-size: 1.25rem;
    font-weight: 800;
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.notice-title-modern a {
    color: var(--gray-900);
    text-decoration: none;
    transition: color 0.3s ease;
}

.notice-title-modern a:hover {
    color: var(--primary);
}

.notice-summary-modern {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.notice-card-footer {
    padding: 1.5rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.notice-meta-modern {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: var(--gray-600);
}

.notice-meta-modern svg {
    stroke: var(--gray-400);
    flex-shrink: 0;
}

.notice-link-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    color: var(--primary);
    font-weight: 700;
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.notice-link-modern:hover {
    gap: 0.625rem;
}

.notice-link-modern svg {
    flex-shrink: 0;
}

.notice-expires-modern {
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    background: rgba(239, 68, 68, 0.1);
    border-left: 3px solid #dc2626;
    border-radius: 6px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8125rem;
    color: #dc2626;
    font-weight: 600;
}

.notice-expires-modern svg {
    flex-shrink: 0;
}

/* ===== EMPTY STATE ===== */
.empty-state-modern {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--gray-600);
}

.empty-state-modern svg {
    color: var(--gray-300);
    margin-bottom: 1.5rem;
}

.empty-state-modern h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.empty-state-modern p {
    font-size: 1rem;
    line-height: 1.6;
    max-width: 500px;
    margin: 0 auto;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .notices-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .filters-modern {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-modern-group {
        min-width: 100%;
    }
    
    .btn-filter-apply {
        width: 100%;
        justify-content: center;
    }
    
    .notices-grid-modern {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .notice-card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .notice-link-modern {
        align-self: stretch;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .notices-hero {
        padding: 2.5rem 0 2rem;
    }
    
    .notice-card-header,
    .notice-card-body,
    .notice-card-footer {
        padding: 1.25rem;
    }
    
    .notice-title-modern {
        font-size: 1.125rem;
    }
}
</style>

<script>
function applyFilters() {
    const type = document.getElementById('typeFilter').value;
    const level = document.getElementById('levelFilter').value;
    
    let url = '<?= $url('/avisos') ?>';
    const params = [];
    
    if (type) params.push('type=' + type);
    if (level) params.push('level=' + level);
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    window.location.href = url;
}
</script>
