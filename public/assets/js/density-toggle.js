/**
 * Density Toggle - Alternar modo compacto/confortável
 * Salva preferência no localStorage
 */

(function() {
    'use strict';
    
    // Verificar preferência salva
    const savedDensity = localStorage.getItem('density') || 'comfortable';
    
    // Aplicar densidade ao carregar
    if (savedDensity === 'compact') {
        document.body.classList.add('compact');
    }
    
    /**
     * Criar botão de toggle
     */
    function createDensityToggle() {
        // Verificar se já existe
        if (document.getElementById('density-toggle-btn')) {
            return;
        }
        
        // Criar botão
        const button = document.createElement('button');
        button.id = 'density-toggle-btn';
        button.className = 'density-toggle-button';
        button.setAttribute('aria-label', 'Alternar densidade');
        button.setAttribute('title', 'Alternar densidade da interface');
        
        // Esconder inicialmente se hero existe
        const hero = document.querySelector('.hero, .hero-section');
        if (hero && window.scrollY < (hero.offsetHeight - 100)) {
            button.style.display = 'none';
        }
        
        // Ícone e texto
        const isCompact = document.body.classList.contains('compact');
        button.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <line x1="9" y1="9" x2="15" y2="9"/>
                <line x1="9" y1="15" x2="15" y2="15"/>
            </svg>
            <span class="density-label">${isCompact ? 'Confortável' : 'Compacto'}</span>
        `;
        
        // Event listener
        button.addEventListener('click', toggleDensity);
        
        // Adicionar ao body
        document.body.appendChild(button);
    }
    
    /**
     * Alternar densidade
     */
    function toggleDensity() {
        const isCompact = document.body.classList.toggle('compact');
        
        // Salvar preferência
        localStorage.setItem('density', isCompact ? 'compact' : 'comfortable');
        
        // Atualizar texto do botão
        const button = document.getElementById('density-toggle-btn');
        if (button) {
            const label = button.querySelector('.density-label');
            if (label) {
                label.textContent = isCompact ? 'Confortável' : 'Compacto';
            }
        }
        
        // Feedback visual suave
        document.body.style.transition = 'font-size 0.3s ease';
        
        // Log para debug
        console.log('[Density] Modo:', isCompact ? 'Compacto' : 'Confortável');
    }
    
    /**
     * Criar estilos do botão
     */
    function injectStyles() {
        const styleId = 'density-toggle-styles';
        
        // Verificar se já existe
        if (document.getElementById(styleId)) {
            return;
        }
        
        const style = document.createElement('style');
        style.id = styleId;
        style.textContent = `
            .density-toggle-button {
                position: fixed;
                bottom: 1.5rem;
                left: 1.5rem;
                z-index: 9998;
                background: white;
                border: 1.5px solid rgba(0, 0, 0, 0.12);
                border-radius: 12px;
                padding: 0.75rem 1rem;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-family: 'Inter', sans-serif;
                font-size: 0.875rem;
                font-weight: 500;
                color: #374151;
                transition: all 0.2s ease;
            }
            
            /* ESCONDER COMPLETAMENTE quando hero está visível */
            body:has(.hero) .density-toggle-button,
            body:has(.hero-section) .density-toggle-button {
                display: none !important;
                opacity: 0 !important;
                visibility: hidden !important;
                pointer-events: none !important;
            }
            
            /* Mostrar SOMENTE após scroll */
            body.scrolled .density-toggle-button {
                display: flex !important;
                opacity: 1 !important;
                visibility: visible !important;
                pointer-events: auto !important;
            }
            
            .density-toggle-button:hover {
                background: #f9fafb;
                border-color: #3b82f6;
                color: #3b82f6;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(59, 130, 246, 0.2);
            }
            
            .density-toggle-button svg {
                flex-shrink: 0;
            }
            
            .density-label {
                white-space: nowrap;
            }
            
            /* Dark mode */
            [data-theme="dark"] .density-toggle-button {
                background: #1a1a1a;
                border-color: rgba(255, 255, 255, 0.12);
                color: #e5e5e5;
            }
            
            [data-theme="dark"] .density-toggle-button:hover {
                background: #262626;
                border-color: #3b82f6;
            }
            
            /* Mobile */
            @media (max-width: 768px) {
                .density-toggle-button {
                    bottom: 1rem;
                    left: 1rem;
                    padding: 0.625rem 0.875rem;
                    font-size: 0.8125rem;
                }
                
                .density-toggle-button svg {
                    width: 18px;
                    height: 18px;
                }
            }
            
            /* Esconder em print */
            @media print {
                .density-toggle-button {
                    display: none !important;
                }
            }
        `;
        
        document.head.appendChild(style);
    }
    
    /**
     * Detectar scroll para mostrar botão
     */
    function handleScroll() {
        // Verificar se há hero na página
        const hero = document.querySelector('.hero, .hero-section');
        
        if (hero) {
            const heroHeight = hero.offsetHeight;
            const scrolled = window.scrollY > (heroHeight - 100);
            
            if (scrolled) {
                document.body.classList.add('scrolled');
            } else {
                document.body.classList.remove('scrolled');
            }
        } else {
            // Se não há hero, mostrar sempre
            document.body.classList.add('scrolled');
        }
    }
    
    /**
     * Inicializar
     */
    function init() {
        // Aguardar DOM estar pronto
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                injectStyles();
                createDensityToggle();
                
                // Adicionar listener de scroll
                window.addEventListener('scroll', handleScroll, { passive: true });
                
                // Verificar posição inicial
                handleScroll();
            });
        } else {
            injectStyles();
            createDensityToggle();
            
            // Adicionar listener de scroll
            window.addEventListener('scroll', handleScroll, { passive: true });
            
            // Verificar posição inicial
            handleScroll();
        }
    }
    
    // Iniciar
    init();
    
    // Expor função global (opcional)
    window.toggleDensity = toggleDensity;
    
})();
