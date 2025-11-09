/**
 * Header Dropdown Navigation
 * Gerencia dropdowns desktop e accordion mobile
 */

(function() {
    'use strict';
    
    /**
     * Inicializar dropdowns
     */
    function initDropdowns() {
        const dropdownTriggers = document.querySelectorAll('.nav-dropdown-trigger');
        
        dropdownTriggers.forEach(trigger => {
            const parentLi = trigger.closest('.nav-item-dropdown');
            
            // Desktop: hover está no CSS
            // Mobile: click para toggle
            trigger.addEventListener('click', function(e) {
                // Só prevenir default em mobile
                if (window.innerWidth <= 1024) {
                    e.preventDefault();
                    toggleDropdown(parentLi);
                }
            });
        });
    }
    
    /**
     * Toggle dropdown (mobile accordion)
     */
    function toggleDropdown(parentLi) {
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
    
    /**
     * Fechar dropdowns ao clicar fora
     */
    function closeDropdownsOnClickOutside() {
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.nav-item-dropdown')) {
                document.querySelectorAll('.nav-item-dropdown.active').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });
    }
    
    /**
     * Keyboard navigation
     */
    function initKeyboardNav() {
        const dropdownLinks = document.querySelectorAll('.nav-dropdown a');
        
        dropdownLinks.forEach((link, index) => {
            link.addEventListener('keydown', function(e) {
                const dropdown = link.closest('.nav-dropdown');
                const links = Array.from(dropdown.querySelectorAll('a'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = (index + 1) % links.length;
                    links[nextIndex].focus();
                }
                
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = (index - 1 + links.length) % links.length;
                    links[prevIndex].focus();
                }
                
                if (e.key === 'Escape') {
                    const trigger = dropdown.closest('.nav-item-dropdown').querySelector('.nav-dropdown-trigger');
                    dropdown.closest('.nav-item-dropdown').classList.remove('active');
                    trigger.focus();
                }
            });
        });
    }
    
    /**
     * Fechar dropdowns ao redimensionar (mobile → desktop)
     */
    function handleResize() {
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth > 1024) {
                    // Desktop: fechar todos os dropdowns ativos (accordion mobile)
                    document.querySelectorAll('.nav-item-dropdown.active').forEach(item => {
                        item.classList.remove('active');
                    });
                }
            }, 250);
        });
    }
    
    /**
     * Highlight ativo baseado na URL atual
     */
    function highlightActiveNav() {
        const currentPath = window.location.pathname;
        
        // Remover active de todos
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Adicionar active ao link correspondente
        document.querySelectorAll('.nav-dropdown a').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
                // Também adicionar active ao trigger pai
                const trigger = link.closest('.nav-item-dropdown').querySelector('.nav-dropdown-trigger');
                if (trigger) {
                    trigger.classList.add('active');
                }
            }
        });
        
        // Links principais
        document.querySelectorAll('.main-nav > ul > li > .nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    }
    
    /**
     * Integração com mobile menu toggle existente
     */
    function integrateMobileMenu() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mainNav = document.getElementById('mainNav');
        
        if (mobileMenuToggle && mainNav) {
            // Quando fechar menu mobile, fechar dropdowns
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'class') {
                        if (!mainNav.classList.contains('active')) {
                            // Menu fechado, fechar todos os dropdowns
                            document.querySelectorAll('.nav-item-dropdown.active').forEach(item => {
                                item.classList.remove('active');
                            });
                        }
                    }
                });
            });
            
            observer.observe(mainNav, { attributes: true });
        }
    }
    
    /**
     * Inicializar tudo
     */
    function init() {
        initDropdowns();
        closeDropdownsOnClickOutside();
        initKeyboardNav();
        handleResize();
        highlightActiveNav();
        integrateMobileMenu();
        
        console.log('✅ Header Dropdowns inicializados');
    }
    
    // Executar quando DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();
