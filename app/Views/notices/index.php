<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Avisos e Circulares</h1>
        <p class="page-subtitle">Mantenha-se informado sobre os acontecimentos da escola</p>
    </div>
</section>

<!-- Filters -->
<section class="section pt-0">
    <div class="container">
        <div class="filters-bar">
            <div class="filter-group">
                <label for="typeFilter">Tipo:</label>
                <select id="typeFilter" class="filter-select">
                    <option value="">Todos</option>
                    <option value="aviso" <?= (isset($_GET['type']) && $_GET['type'] === 'aviso') ? 'selected' : '' ?>>Avisos</option>
                    <option value="circular" <?= (isset($_GET['type']) && $_GET['type'] === 'circular') ? 'selected' : '' ?>>Circulares</option>
                    <option value="evento" <?= (isset($_GET['type']) && $_GET['type'] === 'evento') ? 'selected' : '' ?>>Eventos</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="levelFilter">Nível:</label>
                <select id="levelFilter" class="filter-select">
                    <option value="">Todos</option>
                    <option value="Pre" <?= (isset($_GET['level']) && $_GET['level'] === 'Pre') ? 'selected' : '' ?>>Pré-Escolar</option>
                    <option value="EP1" <?= (isset($_GET['level']) && $_GET['level'] === 'EP1') ? 'selected' : '' ?>>EP1</option>
                    <option value="EP2" <?= (isset($_GET['level']) && $_GET['level'] === 'EP2') ? 'selected' : '' ?>>EP2</option>
                    <option value="ESG1" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG1') ? 'selected' : '' ?>>ESG1</option>
                    <option value="ESG2" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG2') ? 'selected' : '' ?>>ESG2</option>
                </select>
            </div>
            
            <button class="btn btn-secondary" onclick="applyFilters()">Filtrar</button>
        </div>
    </div>
</section>

<!-- Notices Grid -->
<section class="section pt-0">
    <div class="container">
        <?php if (!empty($notices)): ?>
            <div class="notices-grid-large">
                <?php foreach ($notices as $notice): ?>
                    <article class="notice-card-large">
                        <div class="notice-header">
                            <span class="notice-badge notice-<?= $e($notice['type']) ?>"><?= ucfirst($e($notice['type'])) ?></span>
                            <?php if (!empty($notice['level']) && $notice['level'] !== 'all'): ?>
                                <span class="notice-level"><?= $e($notice['level']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <h3 class="notice-title">
                            <a href="<?= $url('/avisos/' . $notice['id']) ?>"><?= $e($notice['title']) ?></a>
                        </h3>
                        
                        <?php if (!empty($notice['summary'])): ?>
                            <p class="notice-summary"><?= $e($notice['summary']) ?></p>
                        <?php endif; ?>
                        
                        <div class="notice-footer">
                            <div class="notice-meta">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 6v6l4 2"/>
                                </svg>
                                <time><?= $formatDate($notice['published_at'] ?? $notice['created_at']) ?></time>
                            </div>
                            
                            <?php if (!empty($notice['expires_at'])): ?>
                                <div class="notice-expires">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                        <line x1="12" y1="9" x2="12" y2="13"/>
                                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                    Expira em: <?= $formatDate($notice['expires_at']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <a href="<?= $url('/avisos/' . $notice['id']) ?>" class="notice-link">Ler mais →</a>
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
            <div class="empty-state">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <h3>Nenhum aviso encontrado</h3>
                <p>Não há avisos disponíveis no momento ou nenhum aviso corresponde aos filtros selecionados.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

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
