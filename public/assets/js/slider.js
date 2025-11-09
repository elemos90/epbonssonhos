/**
 * Hero Slider - Sistema de slides automático
 */

(function() {
    'use strict';
    
    const heroSlider = {
        slides: null,
        indicators: null,
        currentSlide: 0,
        slideInterval: null,
        intervalDuration: 8000, // 8 segundos (tempo confortável para ler)
        
        init() {
            this.slides = document.querySelectorAll('.hero-slide');
            this.indicators = document.querySelectorAll('.hero-indicator');
            
            if (this.slides.length === 0) return;
            
            // Mostrar primeiro slide
            this.showSlide(0);
            
            // Configurar indicadores
            this.indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    this.goToSlide(index);
                });
            });
            
            // Iniciar autoplay
            this.startAutoPlay();
            
            // Pausar ao passar mouse
            const heroSection = document.querySelector('.hero');
            if (heroSection) {
                heroSection.addEventListener('mouseenter', () => this.stopAutoPlay());
                heroSection.addEventListener('mouseleave', () => this.startAutoPlay());
            }
            
            // Pausar quando tab não está visível
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    this.stopAutoPlay();
                } else {
                    this.startAutoPlay();
                }
            });
        },
        
        showSlide(index) {
            // Remover classe active de todos
            this.slides.forEach(slide => slide.classList.remove('active'));
            this.indicators.forEach(indicator => indicator.classList.remove('active'));
            
            // Adicionar classe active ao slide atual
            this.slides[index].classList.add('active');
            this.indicators[index].classList.add('active');
            
            this.currentSlide = index;
        },
        
        nextSlide() {
            let next = this.currentSlide + 1;
            if (next >= this.slides.length) {
                next = 0;
            }
            this.showSlide(next);
        },
        
        goToSlide(index) {
            this.stopAutoPlay();
            this.showSlide(index);
            this.startAutoPlay();
        },
        
        startAutoPlay() {
            this.stopAutoPlay(); // Limpar intervalo existente
            this.slideInterval = setInterval(() => {
                this.nextSlide();
            }, this.intervalDuration);
        },
        
        stopAutoPlay() {
            if (this.slideInterval) {
                clearInterval(this.slideInterval);
                this.slideInterval = null;
            }
        }
    };
    
    // Inicializar quando DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => heroSlider.init());
    } else {
        heroSlider.init();
    }
    
})();
