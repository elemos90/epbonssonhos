<!-- Breadcrumb -->
<nav class="breadcrumb">
    <div class="container">
        <a href="<?= $url('/') ?>">Início</a>
        <span>/</span>
        <a href="<?= $url('/avisos') ?>">Avisos</a>
        <span>/</span>
        <span><?= $e($notice['title']) ?></span>
    </div>
</nav>

<!-- Notice Detail -->
<section class="section">
    <div class="container">
        <article class="notice-detail">
            <div class="notice-detail-header">
                <div class="notice-badges">
                    <span class="notice-badge notice-<?= $e($notice['type']) ?>"><?= ucfirst($e($notice['type'])) ?></span>
                    <?php if (!empty($notice['level']) && $notice['level'] !== 'all'): ?>
                        <span class="notice-level"><?= $e($notice['level']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($notice['class']) && $notice['class'] !== 'all'): ?>
                        <span class="notice-level"><?= $e($notice['class']) ?></span>
                    <?php endif; ?>
                </div>
                
                <h1 class="notice-detail-title"><?= $e($notice['title']) ?></h1>
                
                <div class="notice-detail-meta">
                    <div class="meta-item">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>
                        <span>Publicado em <?= $formatDate($notice['published_at'] ?? $notice['created_at']) ?></span>
                    </div>
                    
                    <?php if (!empty($notice['expires_at'])): ?>
                        <div class="meta-item text-warning">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                <line x1="12" y1="9" x2="12" y2="13"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                            <span>Válido até <?= $formatDate($notice['expires_at']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (!empty($notice['summary'])): ?>
                <div class="notice-summary">
                    <p><strong><?= $e($notice['summary']) ?></strong></p>
                </div>
            <?php endif; ?>
            
            <div class="notice-body">
                <?= nl2br($e($notice['body'])) ?>
            </div>
            
            <?php if (!empty($notice['attachments_json'])): ?>
                <?php $attachments = json_decode($notice['attachments_json'], true); ?>
                <?php if (is_array($attachments) && count($attachments) > 0): ?>
                    <div class="notice-attachments">
                        <h3>📎 Anexos</h3>
                        <div class="attachments-list">
                            <?php foreach ($attachments as $attachment): ?>
                                <a href="<?= $e($attachment['url'] ?? '#') ?>" class="attachment-item" download>
                                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                    </svg>
                                    <span><?= $e($attachment['name'] ?? 'Arquivo') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="notice-actions">
                <a href="<?= $url('/avisos') ?>" class="btn btn-outline">
                    ← Voltar aos Avisos
                </a>
                
                <button onclick="window.print()" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    Imprimir
                </button>
                
                <button onclick="shareNotice()" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="18" cy="5" r="3"/>
                        <circle cx="6" cy="12" r="3"/>
                        <circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                    Partilhar
                </button>
            </div>
        </article>
    </div>
</section>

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
