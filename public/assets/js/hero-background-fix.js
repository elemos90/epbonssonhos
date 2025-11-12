/**
 * Hero Background Fix
 * Garante que as imagens de fundo permaneçam visíveis em mobile
 */

(function() {
    'use strict';
    
    // Executar imediatamente e após DOM ready
    function forceHeroBackground() {
        if (window.innerWidth > 768) return; // Apenas mobile
        
        const slides = document.querySelectorAll('.hero-slide');
        
        if (slides.length === 0) {
            console.log('⚠️ Nenhum slide encontrado');
            return;
        }
        
        console.log('🎨 Hero Background Fix: Forçando visibilidade dos slides');
        
        slides.forEach((slide, index) => {
            const bgImage = slide.style.backgroundImage;
            const dataImage = slide.getAttribute('data-bg-image');
            const sideImage = slide.getAttribute('data-side-image');
            
            console.log(`Slide ${index}:`, {
                bgImage,
                dataImage,
                sideImage,
                hasActive: slide.classList.contains('active')
            });
            
            // Garantir que o style inline seja preservado
            if (bgImage && bgImage !== 'none') {
                slide.style.setProperty('background-image', bgImage, 'important');
                slide.style.setProperty('background-size', 'cover', 'important');
                slide.style.setProperty('background-position', 'center', 'important');
                slide.style.setProperty('display', 'block', 'important');
                slide.style.setProperty('visibility', 'visible', 'important');
                
                if (index === 0 || slide.classList.contains('active')) {
                    slide.style.setProperty('opacity', '1', 'important');
                    console.log(`✅ Slide ${index} forçado como visível`);
                } else {
                    slide.style.setProperty('opacity', '0', 'important');
                }
            }
            
            // Em mobile, usar side image se disponível
            if (window.innerWidth <= 768 && sideImage) {
                const sideImageUrl = sideImage.replace('/public/', '/');
                slide.style.setProperty('background-image', `url('${sideImageUrl}')`, 'important');
                console.log(`📱 Slide ${index}: Aplicada side image em mobile`);
            }
        });
        
        // Garantir que pelo menos o primeiro slide esteja visível
        const firstSlide = slides[0];
        if (firstSlide) {
            firstSlide.style.setProperty('opacity', '1', 'important');
            firstSlide.classList.add('active');
            console.log('✅ Primeiro slide forçado como ativo');
        }
    }
    
    // Executar múltiplas vezes para garantir
    forceHeroBackground(); // Imediatamente
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', forceHeroBackground);
    } else {
        forceHeroBackground();
    }
    
    // Após um pequeno delay para sobrescrever outros scripts
    setTimeout(forceHeroBackground, 100);
    setTimeout(forceHeroBackground, 500);
    setTimeout(forceHeroBackground, 1000);
    
    // Reforçar ao redimensionar
    window.addEventListener('resize', function() {
        clearTimeout(this.resizeTimer);
        this.resizeTimer = setTimeout(forceHeroBackground, 250);
    });
    
    console.log('🎨 Hero Background Fix: Script carregado');
})();
