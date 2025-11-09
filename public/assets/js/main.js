/**
 * Escola Privada Bons Sonhos - Main JavaScript
 * Design Moderno e Profissional
 */

(function() {
    'use strict';
    
    /* ============================================
       THEME TOGGLE - Modo Claro/Escuro
       ============================================ */
    const themeToggle = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    document.documentElement.setAttribute('data-theme', currentTheme);
    
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const theme = document.documentElement.getAttribute('data-theme');
            const newTheme = theme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Animação no botão
            this.style.transform = 'rotate(360deg)';
            setTimeout(() => {
                this.style.transform = 'rotate(0deg)';
            }, 300);
        });
        
        themeToggle.style.transition = 'transform 0.3s ease';
    }
    
    /* ============================================
       HEADER SCROLL - Efeito ao rolar
       ============================================ */
    const header = document.querySelector('.site-header');
    let lastScroll = 0;
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        // Adicionar classe quando rolar
        if (currentScroll > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });
    
    /* ============================================
       MOBILE MENU - Menu responsivo
       ============================================ */
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    let menuOverlay = null;
    
    if (mobileMenuToggle && mainNav) {
        // Criar overlay
        menuOverlay = document.createElement('div');
        menuOverlay.className = 'menu-overlay';
        document.body.appendChild(menuOverlay);
        
        // Toggle menu
        mobileMenuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            mainNav.classList.toggle('active');
            this.classList.toggle('active');
            menuOverlay.classList.toggle('active');
            document.body.style.overflow = mainNav.classList.contains('active') ? 'hidden' : '';
        });
        
        // Fechar ao clicar no overlay
        menuOverlay.addEventListener('click', function() {
            mainNav.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            this.classList.remove('active');
            document.body.style.overflow = '';
        });
        
        // Fechar ao clicar em um link
        const navLinks = mainNav.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    mainNav.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                    menuOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
    }
    
    /* ============================================
       SMOOTH SCROLL - Rolagem suave
       ============================================ */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const headerHeight = header ? header.offsetHeight : 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    /* ============================================
       ALERTS - Auto-hide com animação
       ============================================ */
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        // Botão de fechar (se existir)
        const closeBtn = alert.querySelector('.alert-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                hideAlert(alert);
            });
        }
        
        // Auto-hide após 5 segundos
        setTimeout(() => {
            hideAlert(alert);
        }, 5000);
    });
    
    function hideAlert(alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        alert.style.transition = 'all 0.3s ease-out';
        setTimeout(() => alert.remove(), 300);
    }
    
    /* ============================================
       INTERSECTION OBSERVER - Animações ao scroll
       ============================================ */
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observar cards
    const cards = document.querySelectorAll('.course-card, .notice-card, .event-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `all 0.5s ease-out ${index * 0.1}s`;
        observer.observe(card);
    });
    
    /* ============================================
       FORM VALIDATION - Validação moderna
       ============================================ */
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            let firstError = null;
            
            requiredFields.forEach(field => {
                const parent = field.closest('.form-group') || field.parentElement;
                
                if (!field.value.trim()) {
                    isValid = false;
                    parent.classList.add('has-error');
                    field.classList.add('error');
                    
                    if (!firstError) {
                        firstError = field;
                    }
                } else {
                    parent.classList.remove('has-error');
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Focar no primeiro campo com erro
                if (firstError) {
                    firstError.focus();
                }
                
                // Mostrar mensagem
                showNotification('Por favor, preencha todos os campos obrigatórios.', 'error');
            }
        });
        
        // Limpar erros ao digitar
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                const parent = this.closest('.form-group') || this.parentElement;
                parent.classList.remove('has-error');
                this.classList.remove('error');
            });
        });
    });
    
    /* ============================================
       NOTIFICATIONS - Sistema de notificações
       ============================================ */
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.textContent = message;
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.style.maxWidth = '400px';
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            hideAlert(notification);
        }, 3000);
    }
    
    /* ============================================
       LAZY LOADING - Imagens
       ============================================ */
    if ('loading' in HTMLImageElement.prototype) {
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(img => {
            if (img.dataset.src) {
                img.src = img.dataset.src;
            }
        });
    } else {
        // Fallback com Intersection Observer
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                    }
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
    /* ============================================
       HERO SLIDER - Auto-play e navegação
       ============================================ */
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroContainers = document.querySelectorAll('.hero-container');
    const heroIndicators = document.querySelectorAll('.hero-indicator');
    
    if (heroSlides.length > 1) {
        let currentSlide = 0;
        let slideInterval;
        const slideDelay = 5000; // 5 segundos
        
        function goToSlide(index) {
            // Remover active de todos
            heroSlides.forEach(slide => slide.classList.remove('active'));
            heroContainers.forEach(container => container.classList.remove('active'));
            heroIndicators.forEach(indicator => indicator.classList.remove('active'));
            
            // Adicionar active ao slide atual
            heroSlides[index].classList.add('active');
            heroContainers[index].classList.add('active');
            if (heroIndicators[index]) {
                heroIndicators[index].classList.add('active');
            }
            
            currentSlide = index;
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % heroSlides.length;
            goToSlide(currentSlide);
        }
        
        function startAutoPlay() {
            slideInterval = setInterval(nextSlide, slideDelay);
        }
        
        function stopAutoPlay() {
            clearInterval(slideInterval);
        }
        
        // Indicadores clicáveis
        heroIndicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                stopAutoPlay();
                goToSlide(index);
                startAutoPlay();
            });
        });
        
        // Pausar ao hover no hero
        const hero = document.querySelector('.hero');
        if (hero) {
            hero.addEventListener('mouseenter', stopAutoPlay);
            hero.addEventListener('mouseleave', startAutoPlay);
        }
        
        // Iniciar auto-play
        startAutoPlay();
    }
    
    /* ============================================
       PERFORMANCE - Debounce helper
       ============================================ */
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
    
    // Otimizar eventos de resize
    window.addEventListener('resize', debounce(() => {
        // Fechar menu mobile ao redimensionar
        if (window.innerWidth > 768 && mainNav) {
            mainNav.classList.remove('active');
            if (mobileMenuToggle) {
                mobileMenuToggle.classList.remove('active');
            }
            if (menuOverlay) {
                menuOverlay.classList.remove('active');
            }
            document.body.style.overflow = '';
        }
    }, 250));
    
    console.log('🎓 Escola Privada Bons Sonhos - Sistema carregado com sucesso!');
    
})();
