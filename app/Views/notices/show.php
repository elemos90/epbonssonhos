<!-- Breadcrumb Modern -->
<nav class="breadcrumb-modern">
    <div class="container">
        <div class="breadcrumb-items">
            <a href="<?= $url('/') ?>" class="breadcrumb-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                </svg>
                Início
            </a>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="breadcrumb-separator">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            <a href="<?= $url('/avisos') ?>" class="breadcrumb-item">Avisos</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="breadcrumb-separator">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            <span class="breadcrumb-current"><?= $e($notice['title']) ?></span>
        </div>
    </div>
</nav>

<!-- Notice Detail -->
<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <article class="notice-detail-modern">
            <!-- Header Card -->
            <div class="notice-header-card">
                <div class="notice-badges-modern">
                    <span class="notice-badge-detail badge-<?= $e($notice['type']) ?>">
                        <?php if ($notice['type'] === 'aviso'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        <?php elseif ($notice['type'] === 'circular'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        <?php else: ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        <?php endif; ?>
                        <?= ucfirst($e($notice['type'])) ?>
                    </span>
                    <?php if (!empty($notice['level']) && $notice['level'] !== 'all'): ?>
                        <span class="notice-level-detail"><?= $e($notice['level']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($notice['class']) && $notice['class'] !== 'all'): ?>
                        <span class="notice-level-detail"><?= $e($notice['class']) ?></span>
                    <?php endif; ?>
                </div>
                
                <h1 class="notice-title-detail"><?= $e($notice['title']) ?></h1>
                
                <div class="notice-meta-detail">
                    <div class="meta-item-detail">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Publicado em <?= $formatDate($notice['published_at'] ?? $notice['created_at']) ?></span>
                    </div>
                    
                    <?php if (!empty($notice['expires_at'])): ?>
                        <div class="meta-item-detail meta-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            <span>Válido até <?= $formatDate($notice['expires_at']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (!empty($notice['summary'])): ?>
                <div class="notice-summary-detail">
                    <?= $e($notice['summary']) ?>
                </div>
            <?php endif; ?>
            
            <div class="notice-body-detail">
                <?= $notice['body'] ?>
            </div>
            
            <?php if (!empty($notice['attachments_json'])): ?>
                <?php $attachments = json_decode($notice['attachments_json'], true); ?>
                <?php if (is_array($attachments) && count($attachments) > 0): ?>
                    <div class="notice-attachments-detail">
                        <h3 class="attachments-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                            </svg>
                            Anexos
                        </h3>
                        <div class="attachments-grid">
                            <?php foreach ($attachments as $attachment): ?>
                                <a href="<?= $e($attachment['url'] ?? '#') ?>" class="attachment-card" download>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <span><?= $e($attachment['name'] ?? 'Arquivo') ?></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="download-icon">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="notice-actions-detail">
                <a href="<?= $url('/avisos') ?>" class="btn-detail btn-outline-detail">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Voltar aos Avisos
                </a>
                
                <button onclick="window.print()" class="btn-detail btn-secondary-detail">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Imprimir
                </button>
                
                <button onclick="shareNotice()" class="btn-detail btn-secondary-detail">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="18" cy="5" r="3"></circle>
                        <circle cx="6" cy="12" r="3"></circle>
                        <circle cx="18" cy="19" r="3"></circle>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                    </svg>
                    Partilhar
                </button>
            </div>
        </article>
    </div>
</section>

<style>
/* ===== BREADCRUMB MODERN ===== */
.breadcrumb-modern {
    background: var(--gray-50);
    padding: 1rem 0;
    border-bottom: 1px solid var(--gray-200);
}

.breadcrumb-items {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-600);
    text-decoration: none;
    font-size: 0.9375rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.breadcrumb-item:hover {
    color: var(--primary);
}

.breadcrumb-item svg {
    flex-shrink: 0;
}

.breadcrumb-separator {
    color: var(--gray-400);
    flex-shrink: 0;
}

.breadcrumb-current {
    color: var(--gray-900);
    font-weight: 600;
    font-size: 0.9375rem;
}

/* ===== NOTICE DETAIL MODERN ===== */
.notice-detail-modern {
    max-width: 900px;
    margin: 0 auto;
}

.notice-header-card {
    background: white;
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    margin-bottom: 2rem;
}

.notice-badges-modern {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.notice-badge-detail {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.notice-badge-detail.badge-aviso {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
}

.notice-badge-detail.badge-circular {
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
}

.notice-badge-detail.badge-evento {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
}

.notice-badge-detail svg {
    flex-shrink: 0;
}

.notice-level-detail {
    padding: 0.625rem 1rem;
    background: var(--gray-100);
    color: var(--gray-700);
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 700;
}

.notice-title-detail {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 900;
    color: var(--gray-900);
    line-height: 1.3;
    margin-bottom: 1.5rem;
}

.notice-meta-detail {
    display: flex;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.meta-item-detail {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-600);
    font-size: 0.9375rem;
}

.meta-item-detail svg {
    color: var(--gray-400);
    flex-shrink: 0;
}

.meta-warning {
    color: #dc2626 !important;
}

.meta-warning svg {
    color: #dc2626 !important;
}

/* ===== SUMMARY & BODY ===== */
.notice-summary-detail {
    background: #eff6ff;
    border-left: 4px solid #3b82f6;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    font-size: 1.125rem;
    font-weight: 600;
    line-height: 1.7;
    color: #1e40af;
}

.notice-body-detail {
    background: white;
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    margin-bottom: 2rem;
    font-size: 1.0625rem;
    line-height: 1.8;
    color: var(--gray-700);
}

.notice-body-detail p {
    margin-bottom: 1.25rem;
}

.notice-body-detail p:last-child {
    margin-bottom: 0;
}

.notice-body-detail strong {
    font-weight: 700;
    color: var(--gray-900);
}

.notice-body-detail br {
    display: block;
    margin-bottom: 0.5rem;
    content: "";
}

.notice-body-detail ul,
.notice-body-detail ol {
    margin-left: 1.5rem;
    margin-bottom: 1.25rem;
}

.notice-body-detail li {
    margin-bottom: 0.5rem;
}

/* ===== ATTACHMENTS ===== */
.notice-attachments-detail {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    margin-bottom: 2rem;
}

.attachments-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 1.5rem;
}

.attachments-title svg {
    color: var(--primary);
}

.attachments-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1rem;
}

.attachment-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: var(--gray-50);
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    text-decoration: none;
    color: var(--gray-900);
    font-weight: 600;
    font-size: 0.9375rem;
    transition: all 0.3s ease;
    position: relative;
}

.attachment-card:hover {
    background: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.attachment-card > svg:first-child {
    color: var(--primary);
    flex-shrink: 0;
}

.attachment-card span {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.download-icon {
    color: var(--gray-400);
    flex-shrink: 0;
}

.attachment-card:hover .download-icon {
    color: var(--primary);
}

/* ===== ACTIONS ===== */
.notice-actions-detail {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.75rem;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.9375rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-outline-detail {
    background: white;
    color: var(--primary);
    border: 2px solid var(--primary);
}

.btn-outline-detail:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-secondary-detail {
    background: var(--gray-100);
    color: var(--gray-700);
    border: 2px solid var(--gray-200);
}

.btn-secondary-detail:hover {
    background: var(--gray-200);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .notice-header-card,
    .notice-body-detail,
    .notice-attachments-detail {
        padding: 1.5rem;
    }
    
    .notice-meta-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .attachments-grid {
        grid-template-columns: 1fr;
    }
    
    .notice-actions-detail {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-detail {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .notice-header-card,
    .notice-body-detail,
    .notice-attachments-detail {
        padding: 1.25rem;
    }
    
    .notice-summary-detail {
        font-size: 1rem;
        padding: 1.25rem;
    }
    
    .notice-body-detail {
        font-size: 1rem;
    }
    
    .notice-body-detail p {
        margin-bottom: 1rem;
    }
}
</style>

<script>
function shareNotice() {
    if (navigator.share) {
        navigator.share({
            title: '<?= addslashes($notice['title']) ?>',
            text: '<?= addslashes($notice['summary'] ?? '') ?>',
            url: window.location.href
        }).catch(() => {});
    } else {
        // Fallback: copiar URL
        navigator.clipboard.writeText(window.location.href);
        alert('Link copiado para a área de transferência!');
    }
}
</script>
