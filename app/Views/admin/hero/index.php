<div class="page-header">
    <h1 class="page-title">🎬 Hero Slider</h1>
    <a href="<?= $url('/admin/hero-slider/criar') ?>" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Novo Slide
    </a>
</div>

<?php if (empty($slides)): ?>
<div class="card">
    <div class="card-body text-center" style="padding: 4rem 2rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">🎬</div>
        <h2 style="margin-bottom: 1rem; color: var(--gray-700);">Nenhum slide criado</h2>
        <p style="color: var(--gray-600); margin-bottom: 2rem;">
            Crie o primeiro slide para o hero da página inicial
        </p>
        <a href="<?= $url('/admin/hero-slider/criar') ?>" class="btn btn-primary btn-large">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Criar Primeiro Slide
        </a>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Slides do Hero</h2>
        <p class="card-subtitle">Arraste para reordenar os slides</p>
    </div>
    <div class="card-body" style="padding: 0;">
        <div id="slidesList">
            <?php foreach ($slides as $slide): ?>
            <div class="slide-item" data-id="<?= $slide['id'] ?>">
                <div class="slide-drag-handle">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </div>
                
                <div class="slide-image">
                    <img src="<?= $asset($slide['background_image']) ?>" alt="<?= $e($slide['title']) ?>">
                </div>
                
                <div class="slide-info">
                    <h3><?= $e($slide['title']) ?></h3>
                    <p><?= $e(mb_substr($slide['subtitle'], 0, 80)) ?><?= mb_strlen($slide['subtitle']) > 80 ? '...' : '' ?></p>
                    <div class="slide-meta">
                        <span class="badge badge-<?= $slide['status'] === 'active' ? 'success' : 'secondary' ?>">
                            <?= $slide['status'] === 'active' ? 'Ativo' : 'Inativo' ?>
                        </span>
                        <span style="color: var(--gray-600); font-size: 0.875rem;">
                            Posição: <?= $slide['order_position'] ?>
                        </span>
                    </div>
                </div>
                
                <div class="slide-actions">
                    <a href="<?= $url('/admin/hero-slider/' . $slide['id'] . '/editar') ?>" 
                       class="btn-icon btn-primary" 
                       title="Editar">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </a>
                    
                    <form method="POST" 
                          action="<?= $url('/admin/hero-slider/' . $slide['id'] . '/deletar') ?>" 
                          style="display: inline;"
                          onsubmit="return confirm('Tem certeza que deseja deletar este slide?')">
                        <?= $csrf() ?>
                        <button type="submit" class="btn-icon btn-danger" title="Deletar">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                <line x1="10" y1="11" x2="10" y2="17"/>
                                <line x1="14" y1="11" x2="14" y2="17"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Sortable.js para drag & drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" onload="initHeroSliderDragDrop()"></script>
<script>
function initHeroSliderDragDrop() {
    console.log('🎬 Inicializando Hero Slider Drag & Drop...');
    
    const slidesList = document.getElementById('slidesList');
    console.log('slidesList encontrado:', slidesList);
    
    if (!slidesList) {
        console.error('❌ Elemento #slidesList não encontrado!');
        return;
    }
    
    const items = slidesList.querySelectorAll('.slide-item');
    console.log('Número de slides:', items.length);
    
    if (items.length === 0) {
        console.warn('⚠️ Nenhum slide encontrado!');
        return;
    }
    
    // Verificar se Sortable está disponível
    if (typeof Sortable === 'undefined') {
        console.error('❌ Sortable.js não carregado!');
        return;
    }
    
    console.log('✅ Sortable.js carregado');
    
    let isSaving = false;
    
    try {
        const sortable = Sortable.create(slidesList, {
            handle: '.slide-drag-handle',
            animation: 200,
            easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            chosenClass: 'sortable-chosen',
            
            onStart: function(evt) {
                console.log('🎯 Drag iniciado - Item:', evt.item.dataset.id);
                evt.item.classList.add('is-dragging');
                document.body.style.cursor = 'grabbing';
            },
            
            onEnd: function(evt) {
                console.log('🎯 Drag finalizado - De:', evt.oldIndex, 'Para:', evt.newIndex);
                evt.item.classList.remove('is-dragging');
                document.body.style.cursor = '';
                
                if (isSaving) return;
                
                // Obter nova ordem
                const items = slidesList.querySelectorAll('.slide-item');
                const order = Array.from(items).map(item => item.dataset.id);
                
                // Mostrar loading
                isSaving = true;
                showToast('Salvando ordem...', 'info', true);
                
                // Preparar dados
                const formData = new URLSearchParams();
                formData.append('csrf_token', '<?= $_SESSION['csrf_token'] ?>');
                formData.append('order', JSON.stringify(order));
                
                // Enviar ao servidor
                console.log('Enviando ordem:', order);
                
                fetch('<?= $url('/admin/hero-slider/reordenar') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.text().then(text => {
                        console.log('Response text:', text);
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('Erro ao parsear JSON:', text);
                            throw new Error('Resposta inválida do servidor');
                        }
                    });
                })
                .then(data => {
                    console.log('Data recebida:', data);
                    isSaving = false;
                    
                    if (data.success) {
                        // Atualizar números de posição com animação
                        items.forEach((item, index) => {
                            const metaSpan = item.querySelector('.slide-meta span:last-child');
                            if (metaSpan) {
                                metaSpan.style.opacity = '0';
                                setTimeout(() => {
                                    metaSpan.textContent = 'Posição: ' + (index + 1);
                                    metaSpan.style.opacity = '1';
                                }, 100);
                            }
                        });
                        
                        showToast('✓ Ordem salva com sucesso!', 'success');
                    } else {
                        console.error('Erro:', data.message);
                        showToast('✕ ' + (data.message || 'Erro ao salvar ordem'), 'error');
                    }
                })
                .catch(error => {
                    isSaving = false;
                    showToast('✕ Erro ao salvar ordem', 'error');
                    console.error('Erro ao reordenar:', error);
                });
            }
        });
        
        console.log('✅ Sortable inicializado com sucesso!');
        console.log('Handles encontrados:', slidesList.querySelectorAll('.slide-drag-handle').length);
        
    } catch (error) {
        console.error('❌ Erro ao inicializar Sortable:', error);
    }
    
    // Sistema de toast notifications
    function showToast(message, type = 'info', persist = false) {
        // Remover toasts anteriores
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();
        
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.add('show'), 10);
        
        if (!persist) {
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    }
}

// Fallback: Se DOMContentLoaded já aconteceu, executar imediatamente
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Sortable !== 'undefined' && typeof initHeroSliderDragDrop === 'function') {
            initHeroSliderDragDrop();
        }
    });
} else {
    // DOM já carregado, Sortable será carregado via onload
    if (typeof Sortable !== 'undefined' && typeof initHeroSliderDragDrop === 'function') {
        initHeroSliderDragDrop();
    }
}
</script>

<style>
.slide-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-bottom: 1px solid var(--gray-200);
    background: var(--white);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.slide-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--primary);
    opacity: 0;
    transition: opacity 0.3s;
}

.slide-item:hover {
    background: var(--gray-50);
    transform: translateX(2px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.slide-item:hover::before {
    opacity: 1;
}

.slide-item:last-child {
    border-bottom: none;
}

/* Drag Handle - Melhorado */
.slide-drag-handle {
    cursor: grab;
    color: var(--gray-400);
    padding: 0.75rem;
    border-radius: 8px;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.slide-drag-handle:hover {
    color: var(--primary);
    background: rgba(91, 104, 244, 0.1);
    transform: scale(1.1);
}

.slide-drag-handle:active {
    cursor: grabbing;
    transform: scale(0.95);
}

.slide-drag-handle svg {
    transition: transform 0.2s;
}

.slide-drag-handle:hover svg {
    transform: translateY(-1px);
}

/* Imagem com efeito */
.slide-image {
    width: 120px;
    height: 80px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.slide-item:hover .slide-image {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.slide-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.slide-item:hover .slide-image img {
    transform: scale(1.1);
}

.slide-info {
    flex: 1;
    min-width: 0;
}

.slide-info h3 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
    color: var(--gray-900);
    transition: color 0.2s;
}

.slide-item:hover .slide-info h3 {
    color: var(--primary);
}

.slide-info p {
    font-size: 0.875rem;
    color: var(--gray-600);
    margin: 0 0 0.5rem 0;
    line-height: 1.5;
}

.slide-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.slide-meta span:last-child {
    transition: opacity 0.2s;
}

.slide-actions {
    display: flex;
    gap: 0.5rem;
}

/* Estados de Drag - Melhorados */
.sortable-ghost {
    opacity: 0.3;
    background: linear-gradient(135deg, rgba(91, 104, 244, 0.05) 0%, rgba(91, 104, 244, 0.1) 100%);
    border: 2px dashed var(--primary);
    transform: scale(0.98);
}

.sortable-chosen {
    background: var(--gray-50);
}

.sortable-drag {
    opacity: 1;
    transform: rotate(2deg);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    border: 2px solid var(--primary);
}

.is-dragging {
    cursor: grabbing;
    z-index: 1000;
}

/* Toast Notifications - Sistema Moderno */
.toast-notification {
    position: fixed;
    top: 24px;
    right: 24px;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    font-weight: 500;
    font-size: 0.9375rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    max-width: 400px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.toast-notification.show {
    opacity: 1;
    transform: translateY(0) scale(1);
}

.toast-notification::before {
    content: '';
    width: 20px;
    height: 20px;
    border-radius: 50%;
    flex-shrink: 0;
}

.toast-success {
    background: #D1FAE5;
    color: #065F46;
    border-left: 4px solid #10B981;
}

.toast-success::before {
    background: #10B981;
}

.toast-error {
    background: #FEE2E2;
    color: #991B1B;
    border-left: 4px solid #EF4444;
}

.toast-error::before {
    background: #EF4444;
}

.toast-info {
    background: #DBEAFE;
    color: #1E40AF;
    border-left: 4px solid #3B82F6;
}

.toast-info::before {
    background: #3B82F6;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Animação de pulso no handle */
@keyframes pulse-handle {
    0%, 100% { opacity: 0.4; }
    50% { opacity: 1; }
}

.slide-drag-handle.hint {
    animation: pulse-handle 2s infinite;
}

@media (max-width: 768px) {
    .slide-item {
        flex-wrap: wrap;
    }
    
    .slide-drag-handle {
        order: -1;
        width: 100%;
    }
    
    .slide-actions {
        width: 100%;
        justify-content: flex-end;
    }
    
    .toast-notification {
        right: 16px;
        left: 16px;
        max-width: none;
    }
}
</style>
<?php endif; ?>
