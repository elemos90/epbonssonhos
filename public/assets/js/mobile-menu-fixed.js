/**
 * Mobile Menu Fixed - Correção completa de bugs
 * Resolve loops, eventos duplicados e problemas de fechamento
 */

(function() {
    'use strict';
    
    // ============================================
    // CONSTANTES E CONFIGURAÇÃO
    // ============================================
    
    const MOBILE_BREAKPOINT = 1024; // Padronizado
    const DEBOUNCE_DELAY = 250;
    
    // ============================================
    // ELEMENTOS DO DOM
    // ============================================
    
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    let menuOverlay = null;
    let isMenuOpen = false;
    
    // ============================================
    // UTILITY: DEBOUNCE
    // ============================================
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // ============================================
    // UTILITY: IS MOBILE
    // ============================================
    
    function isMobile() {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    }
    
    // ============================================
    // FUNÇÃO: ABRIR MENU
    // ============================================
    
    function openMenu() {
        if (!mainNav || isMenuOpen) return;
        
        console.log('[Mobile Menu] Abrindo menu');
        
        mainNav.classList.add('active');
        if (mobileMenuToggle) {
            mobileMenuToggle.classList.add('active');
        }
        if (menuOverlay) {
            menuOverlay.classList.add('active');
        }
        document.body.style.overflow = 'hidden';
        isMenuOpen = true;
    }
    
    // ============================================
    // FUNÇÃO: FECHAR MENU
    // ============================================
    
    function closeMenu() {
        if (!mainNav || !isMenuOpen) return;
        
        console.log('[Mobile Menu] Fechando menu');
        
        mainNav.classList.remove('active');
        if (mobileMenuToggle) {
            mobileMenuToggle.classList.remove('active');
        }
        if (menuOverlay) {
            menuOverlay.classList.remove('active');
        }
        document.body.style.overflow = '';
        isMenuOpen = false;
        
        // Fechar todos os dropdowns também
        closeAllDropdowns();
    }
    
    // ============================================
    // FUNÇÃO: TOGGLE MENU
    // ============================================
    
    function toggleMenu() {
        if (isMenuOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    }
    
    // ============================================
    // FUNÇÃO: FECHAR TODOS OS DROPDOWNS
    // ============================================
    
    function closeAllDropdowns() {
        document.querySelectorAll('.nav-item-dropdown.active').forEach(item => {
            item.classList.remove('active');
        });
    }
    
    // ============================================
    // FUNÇÃO: TOGGLE DROPDOWN
    // ============================================
    
    function toggleDropdown(parentLi) {
        if (!parentLi) return;
        
        const isActive = parentLi.classList.contains('active');
        
        // Fechar todos os outros dropdowns
        document.querySelectorAll('.nav-item-dropdown.active').forEach(item => {
            if (item !== parentLi) {
                item.classList.remove('active');
            }
        });
        
        // Toggle o atual
        if (isActive) {
            parentLi.classList.remove('active');
        } else {
            parentLi.classList.add('active');
        }
    }
    
    // ============================================
    // INICIALIZAR OVERLAY
    // ============================================
    
    function initOverlay() {
        if (!mainNav) return;
        
        // Criar overlay se não existir
        menuOverlay = document.querySelector('.menu-overlay');
        if (!menuOverlay) {
            menuOverlay = document.createElement('div');
            menuOverlay.className = 'menu-overlay';
            document.body.appendChild(menuOverlay);
        }
        
        // Click no overlay fecha menu
        menuOverlay.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeMenu();
        });
    }
    
    // ============================================
    // INICIALIZAR TOGGLE BUTTON
    // ============================================
    
    function initToggleButton() {
        if (!mobileMenuToggle) return;
        
        // Remover listeners antigos (se existirem)
        const newToggle = mobileMenuToggle.cloneNode(true);
        mobileMenuToggle.parentNode.replaceChild(newToggle, mobileMenuToggle);
        
        // Adicionar listener limpo
        newToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleMenu();
        });
        
        console.log('[Mobile Menu] Toggle button inicializado');
    }
    
    // ============================================
    // INICIALIZAR DROPDOWN TRIGGERS
    // ============================================
    
    function initDropdownTriggers() {
        const triggers = document.querySelectorAll('.nav-dropdown-trigger');
        
        triggers.forEach(trigger => {
            const parentLi = trigger.closest('.nav-item-dropdown');
            
            // Remover listeners antigos
            const newTrigger = trigger.cloneNode(true);
            trigger.parentNode.replaceChild(newTrigger, trigger);
            
            // Adicionar listener limpo
            newTrigger.addEventListener('click', function(e) {
                if (isMobile()) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleDropdown(parentLi);
                }
                // Desktop: deixar comportamento normal (hover no CSS)
            });
        });
        
        console.log('[Mobile Menu] Dropdown triggers inicializados:', triggers.length);
    }
    
    // ============================================
    // INICIALIZAR LINKS DE NAVEGAÇÃO
    // ============================================
    
    function initNavLinks() {
        // Apenas links DENTRO de dropdowns (não os triggers)
        const dropdownLinks = mainNav.querySelectorAll('.nav-dropdown a');
        
        dropdownLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (isMobile()) {
                    // Dar tempo para navegação antes de fechar
                    setTimeout(() => {
                        closeMenu();
                    }, 100);
                }
            });
        });
        
        // Links principais (que NÃO são triggers)
        const mainLinks = mainNav.querySelectorAll('.nav-link:not(.nav-dropdown-trigger)');
        
        mainLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (isMobile()) {
                    setTimeout(() => {
                        closeMenu();
                    }, 100);
                }
            });
        });
        
        console.log('[Mobile Menu] Nav links inicializados');
    }
    
    // ============================================
    // FECHAR AO CLICAR FORA (DESKTOP)
    // ============================================
    
    function initClickOutside() {
        document.addEventListener('click', function(e) {
            // Apenas em desktop
            if (!isMobile()) {
                if (!e.target.closest('.nav-item-dropdown')) {
                    closeAllDropdowns();
                }
            }
        });
    }
    
    // ============================================
    // HANDLE RESIZE
    // ============================================
    
    const handleResize = debounce(function() {
        if (!isMobile()) {
            // Desktop: fechar menu e dropdowns
            closeMenu();
            closeAllDropdowns();
        }
    }, DEBOUNCE_DELAY);
    
    function initResize() {
        window.addEventListener('resize', handleResize);
    }
    
    // ============================================
    // HANDLE ESC KEY
    // ============================================
    
    function initKeyboard() {
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (isMobile() && isMenuOpen) {
                    closeMenu();
                } else if (!isMobile()) {
                    closeAllDropdowns();
                }
            }
        });
    }
    
    // ============================================
    // PREVENIR SCROLL EM BODY QUANDO MENU ABERTO
    // ============================================
    
    function preventBodyScroll() {
        // Já implementado nas funções openMenu/closeMenu
    }
    
    // ============================================
    // INICIALIZAR TUDO
    // ============================================
    
    function init() {
        console.log('[Mobile Menu] Inicializando...');
        
        if (!mainNav || !mobileMenuToggle) {
            console.warn('[Mobile Menu] Elementos não encontrados');
            return;
        }
        
        // Garantir estado inicial limpo
        isMenuOpen = false;
        closeMenu();
        
        // Inicializar componentes
        initOverlay();
        initToggleButton();
        initDropdownTriggers();
        initNavLinks();
        initClickOutside();
        initResize();
        initKeyboard();
        
        console.log('[Mobile Menu] ✅ Inicializado com sucesso!');
    }
    
    // ============================================
    // EXECUTAR QUANDO DOM ESTIVER PRONTO
    // ============================================
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOM já carregado
        // Aguardar um pouco para garantir que outros scripts carregaram
        setTimeout(init, 100);
    }
    
    // ============================================
    // EXPOR API GLOBAL (opcional)
    // ============================================
    
    window.MobileMenu = {
        open: openMenu,
        close: closeMenu,
        toggle: toggleMenu,
        isOpen: () => isMenuOpen
    };
    
})();
