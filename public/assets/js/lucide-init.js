/**
 * Lucide Icons Initialization
 * 
 * Inicializa todos os ícones Lucide na página
 * Substitui emojis por ícones SVG acessíveis
 */

(function() {
    'use strict';
    
    /**
     * Inicializar Lucide Icons
     */
    function initLucideIcons() {
        if (typeof lucide === 'undefined') {
            console.warn('[Lucide] Biblioteca não carregada. Tentando novamente...');
            setTimeout(initLucideIcons, 100);
            return;
        }
        
        try {
            // Verificar se há ícones para inicializar
            const icons = document.querySelectorAll('[data-lucide]');
            console.log('[Lucide] Encontrados ' + icons.length + ' ícones para inicializar');
            
            // Criar ícones a partir de elementos <i data-lucide="icon-name">
            lucide.createIcons();
            
            console.log('[Lucide] ✅ Ícones inicializados com sucesso');
            
            // Verificar se foram criados
            setTimeout(function() {
                const svgs = document.querySelectorAll('[data-lucide] svg');
                console.log('[Lucide] ' + svgs.length + ' SVGs criados');
                if (svgs.length === 0 && icons.length > 0) {
                    console.error('[Lucide] ⚠️ Ícones não foram renderizados!');
                }
            }, 100);
            
            // Observer para novos ícones adicionados dinamicamente
            observeNewIcons();
            
        } catch (error) {
            console.error('[Lucide] ❌ Erro ao inicializar ícones:', error);
        }
    }
    
    /**
     * Observar DOM para novos ícones adicionados dinamicamente
     */
    function observeNewIcons() {
        const observer = new MutationObserver(function(mutations) {
            let hasNewIcons = false;
            
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            // Verificar se é um ícone ou contém ícones
                            if (node.hasAttribute && node.hasAttribute('data-lucide')) {
                                hasNewIcons = true;
                            } else if (node.querySelectorAll) {
                                const icons = node.querySelectorAll('[data-lucide]');
                                if (icons.length > 0) {
                                    hasNewIcons = true;
                                }
                            }
                        }
                    });
                }
            });
            
            // Reinicializar ícones se novos foram encontrados
            if (hasNewIcons && typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
        
        // Observar mudanças no body
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
    
    /**
     * Helper: Criar ícone programaticamente
     * 
     * @param {string} name Nome do ícone Lucide
     * @param {object} options Opções (size, class, etc)
     * @returns {Element} Elemento SVG do ícone
     */
    function createIcon(name, options = {}) {
        const {
            size = 24,
            className = '',
            color = 'currentColor',
            strokeWidth = 2
        } = options;
        
        const i = document.createElement('i');
        i.setAttribute('data-lucide', name);
        
        if (className) {
            i.className = className;
        }
        
        i.style.width = `${size}px`;
        i.style.height = `${size}px`;
        i.style.color = color;
        i.setAttribute('stroke-width', strokeWidth);
        
        // Converter para SVG
        if (typeof lucide !== 'undefined') {
            lucide.createIcons({
                icons: { [name]: lucide.icons[name] },
                attrs: {
                    class: className,
                    width: size,
                    height: size,
                    color: color,
                    'stroke-width': strokeWidth
                }
            });
        }
        
        return i;
    }
    
    /**
     * Helper: Substituir emoji por ícone
     * 
     * @param {string} emoji Emoji a ser substituído
     * @param {Element} element Elemento que contém o emoji
     */
    function replaceEmojiWithIcon(emoji, element) {
        const emojiToIcon = {
            '📅': 'calendar',
            '📚': 'book-open',
            '📢': 'megaphone',
            '📝': 'file-edit',
            '✏️': 'pencil',
            '🎓': 'graduation-cap',
            '🏫': 'school',
            '👥': 'users',
            '📧': 'mail',
            '📰': 'newspaper',
            '🖼️': 'image',
            '🏠': 'home',
            'ℹ️': 'info',
            '✅': 'check-circle',
            '❌': 'x-circle',
            '⚽': 'trophy',
            '🎨': 'palette',
            '🤝': 'handshake',
            '👨‍🏫': 'user-check',
            '👩‍🏫': 'user-check',
        };
        
        const iconName = emojiToIcon[emoji];
        if (iconName && element) {
            const icon = createIcon(iconName, {
                size: 20,
                className: 'icon icon-inline'
            });
            
            element.replaceWith(icon);
        }
    }
    
    /**
     * Expor API global
     */
    window.LucideHelper = {
        init: initLucideIcons,
        createIcon: createIcon,
        replaceEmoji: replaceEmojiWithIcon
    };
    
    /**
     * Inicializar quando DOM estiver pronto
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLucideIcons);
    } else {
        // DOM já carregado, aguardar Lucide carregar
        if (typeof lucide !== 'undefined') {
            initLucideIcons();
        } else {
            // Aguardar biblioteca carregar
            setTimeout(initLucideIcons, 100);
        }
    }
    
})();
