/**
 * Lucide Icons - Quick Fix
 * Garante que os ícones sejam inicializados mesmo se houver problemas
 */

(function() {
    'use strict';
    
    let attempts = 0;
    const maxAttempts = 20;
    
    function tryInitLucide() {
        attempts++;
        
        console.log(`[Lucide Quick Fix] Tentativa ${attempts}/${maxAttempts}`);
        
        // Verificar se Lucide está carregado
        if (typeof lucide === 'undefined') {
            console.warn('[Lucide Quick Fix] lucide ainda não está definido');
            
            if (attempts < maxAttempts) {
                setTimeout(tryInitLucide, 200);
            } else {
                console.error('[Lucide Quick Fix] ❌ lucide não carregou após ' + maxAttempts + ' tentativas');
                console.error('[Lucide Quick Fix] Verifique se o CDN está acessível');
            }
            return;
        }
        
        // Lucide está carregado!
        console.log('[Lucide Quick Fix] ✅ lucide está carregado:', lucide);
        
        // Contar ícones
        const icons = document.querySelectorAll('[data-lucide]');
        console.log('[Lucide Quick Fix] 📊 Encontrados ' + icons.length + ' ícones');
        
        if (icons.length === 0) {
            console.warn('[Lucide Quick Fix] ⚠️ Nenhum ícone encontrado no DOM');
            return;
        }
        
        // Listar ícones encontrados
        icons.forEach((icon, index) => {
            const name = icon.getAttribute('data-lucide');
            const width = icon.style.width || icon.getAttribute('width');
            const height = icon.style.height || icon.getAttribute('height');
            console.log(`  ${index + 1}. ${name} (${width}x${height})`);
        });
        
        // Tentar criar ícones
        try {
            console.log('[Lucide Quick Fix] Chamando lucide.createIcons()...');
            lucide.createIcons();
            console.log('[Lucide Quick Fix] ✅ lucide.createIcons() executado');
            
            // Verificar após 200ms
            setTimeout(function() {
                const svgs = document.querySelectorAll('[data-lucide] svg');
                console.log('[Lucide Quick Fix] 📊 SVGs criados: ' + svgs.length);
                
                if (svgs.length === 0) {
                    console.error('[Lucide Quick Fix] ❌ Nenhum SVG foi criado!');
                    console.error('[Lucide Quick Fix] Tentando forçar criação individual...');
                    
                    // Tentar criar cada ícone individualmente
                    icons.forEach((icon) => {
                        const name = icon.getAttribute('data-lucide');
                        try {
                            if (lucide.icons && lucide.icons[name]) {
                                const svg = lucide.createElement(lucide.icons[name]);
                                if (svg) {
                                    icon.innerHTML = '';
                                    icon.appendChild(svg);
                                    console.log('[Lucide Quick Fix] ✅ Criado manualmente: ' + name);
                                }
                            } else {
                                console.error('[Lucide Quick Fix] ❌ Ícone não encontrado: ' + name);
                            }
                        } catch (err) {
                            console.error('[Lucide Quick Fix] Erro ao criar ' + name + ':', err);
                        }
                    });
                    
                    // Verificar novamente
                    setTimeout(function() {
                        const finalSvgs = document.querySelectorAll('[data-lucide] svg');
                        if (finalSvgs.length > 0) {
                            console.log('[Lucide Quick Fix] ✅ Criados manualmente: ' + finalSvgs.length + ' SVGs');
                        } else {
                            console.error('[Lucide Quick Fix] ❌ Falha total ao criar ícones');
                        }
                    }, 100);
                    
                } else {
                    console.log('[Lucide Quick Fix] ✅ Ícones renderizados com sucesso!');
                    
                    // Confirmar que estão visíveis
                    let visibleCount = 0;
                    svgs.forEach((svg) => {
                        const rect = svg.getBoundingClientRect();
                        if (rect.width > 0 && rect.height > 0) {
                            visibleCount++;
                        }
                    });
                    console.log('[Lucide Quick Fix] 👁️ Ícones visíveis: ' + visibleCount + '/' + svgs.length);
                }
            }, 200);
            
        } catch (error) {
            console.error('[Lucide Quick Fix] ❌ Erro ao chamar createIcons():', error);
        }
        
        // Observer para ícones adicionados dinamicamente
        const observer = new MutationObserver(function(mutations) {
            let hasNewIcons = false;
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if (node.hasAttribute && node.hasAttribute('data-lucide')) {
                                hasNewIcons = true;
                            } else if (node.querySelectorAll) {
                                const newIcons = node.querySelectorAll('[data-lucide]');
                                if (newIcons.length > 0) {
                                    hasNewIcons = true;
                                }
                            }
                        }
                    });
                }
            });
            
            if (hasNewIcons) {
                console.log('[Lucide Quick Fix] 🆕 Novos ícones detectados, reinicializando...');
                lucide.createIcons();
            }
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
        console.log('[Lucide Quick Fix] 👁️ Observer ativo para novos ícones');
    }
    
    // Iniciar quando DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', tryInitLucide);
    } else {
        tryInitLucide();
    }
    
})();
