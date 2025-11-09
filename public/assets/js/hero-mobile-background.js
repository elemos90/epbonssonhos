/**
 * Hero Mobile Background Switcher
 * Usa side_image como background em mobile ao invés de background_image
 */

(function() {
    'use strict';
    
    // Breakpoint para mobile
    const MOBILE_BREAKPOINT = 768;
    
    /**
     * Verifica se está em mobile
     */
    function isMobile() {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    }
    
    /**
     * Troca background para side_image em mobile
     */
    function switchToMobileBackground() {
        console.log('[Hero Mobile BG] Executando troca...', {
            width: window.innerWidth,
            isMobile: isMobile()
        });
        
        const heroSlides = document.querySelectorAll('.hero-slide');
        console.log('[Hero Mobile BG] Slides encontrados:', heroSlides.length);
        
        heroSlides.forEach((slide, index) => {
            let sideImage = slide.getAttribute('data-side-image');
            const bgImage = slide.getAttribute('data-bg-image');
            
            console.log(`[Hero Mobile BG] Slide ${index}:`, {
                sideImage,
                bgImage,
                isMobile: isMobile()
            });
            
            if (isMobile()) {
                // Mobile: usar side_image se existir
                if (sideImage && sideImage.trim() !== '') {
                    // Corrigir URL removendo /public/ se existir
                    sideImage = sideImage.replace('/public/', '/');
                    
                    console.log(`[Hero Mobile BG] Aplicando side_image no slide ${index}`);
                    slide.style.backgroundImage = `url('${sideImage}')`;
                    slide.style.backgroundSize = 'cover';
                    slide.style.backgroundPosition = 'center';
                    slide.classList.add('mobile-side-bg');
                } else {
                    console.log(`[Hero Mobile BG] Slide ${index} sem side_image, mantendo bg original`);
                }
            } else {
                // Desktop: usar background_image original
                if (bgImage) {
                    console.log(`[Hero Mobile BG] Desktop: aplicando bg_image no slide ${index}`);
                    slide.style.backgroundImage = `url('${bgImage}')`;
                    slide.classList.remove('mobile-side-bg');
                }
            }
        });
        
        console.log('[Hero Mobile BG] Troca concluída!');
    }
    
    /**
     * Inicializar
     */
    function init() {
        console.log('[Hero Mobile BG] Inicializando...');
        
        // Aguardar um pouco para garantir que tudo está carregado
        setTimeout(function() {
            switchToMobileBackground();
        }, 100);
        
        // Reagir a resize (debounced)
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                switchToMobileBackground();
            }, 250);
        });
        
        // Reagir a mudança de orientação
        window.addEventListener('orientationchange', function() {
            setTimeout(function() {
                switchToMobileBackground();
            }, 100);
        });
    }
    
    // Múltiplas formas de inicializar para garantir execução
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    // Forçar execução após window.load também
    window.addEventListener('load', function() {
        console.log('[Hero Mobile BG] Window load - executando novamente');
        setTimeout(switchToMobileBackground, 200);
    });
    
})();
