<!-- Hero Section -->
<section class="course-hero">
    <div class="course-hero-overlay"></div>
    <div class="container">
        <div class="course-hero-content">
            <div class="hero-top-bar">
                <a href="<?= $url('/cursos') ?>" class="btn-back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    Voltar aos Níveis
                </a>
                <span class="course-level-badge"><?= $e($course['level']) ?></span>
            </div>
            <h1 class="course-hero-title"><?= $e($course['title']) ?></h1>
            <p class="course-hero-subtitle"><?= $e($course['description']) ?></p>
        </div>
    </div>
</section>

<!-- Course Details -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem; max-width: 900px; margin: 0 auto;">
            
            <!-- Disciplinas Principais -->
            <?php if (!empty($course['core_subjects_json'])): ?>
                <?php $subjects = json_decode($course['core_subjects_json'], true); ?>
                <?php if (is_array($subjects) && count($subjects) > 0): ?>
                    <div class="course-detail-card">
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 1rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                            Disciplinas Principais
                        </h2>
                        <div class="subjects-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                            <?php foreach ($subjects as $subject): ?>
                                <div style="padding: 1rem; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 8px; text-align: center; font-weight: 600; color: var(--gray-700);">
                                    <?= $e($subject) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Competências Desenvolvidas -->
            <?php if (!empty($course['skills_json'])): ?>
                <?php $skills = json_decode($course['skills_json'], true); ?>
                <?php if (is_array($skills) && count($skills) > 0): ?>
                    <div class="course-detail-card">
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 1rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                            Competências Desenvolvidas
                        </h2>
                        <ul style="list-style: none; padding: 0; display: grid; gap: 0.75rem;">
                            <?php foreach ($skills as $skill): ?>
                                <li style="display: flex; align-items: start; gap: 0.75rem; padding: 0.75rem; background: var(--gray-50); border-left: 3px solid var(--primary); border-radius: 4px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span style="color: var(--gray-700); line-height: 1.6;"><?= $e($skill) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Informações Adicionais -->
            <div class="course-detail-card course-info-card">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; color: white !important;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    Informações Importantes
                </h2>
                <div style="display: grid; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span style="color: white !important;"><strong style="color: white !important;">Duração:</strong> Conforme currículo nacional</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <span style="color: white !important;"><strong style="color: white !important;">Metodologia:</strong> Ensino presencial com apoio pedagógico</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        <span style="color: white !important;"><strong style="color: white !important;">Currículo:</strong> Alinhado ao programa moçambicano</span>
                    </div>
                </div>
            </div>
            
            <!-- Call to Action -->
            <div class="course-actions" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; padding: 1.5rem 0;">
                <a href="<?= $url('/admissoes') ?>" class="btn btn-primary btn-large">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                    Inscrever-se Agora
                </a>
                <a href="<?= $url('/contactos') ?>" class="btn btn-outline btn-large">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    Mais Informações
                </a>
            </div>
            
        </div>
    </div>
</section>

<!-- Nosso Dia a Dia - Galeria de Fotos -->
<section class="gallery-section">
    <div class="container">
        <div class="section-header-center">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                Nosso Dia a Dia
            </h2>
            <p class="section-description">Conheça o ambiente onde seus filhos vão aprender, crescer e se desenvolver</p>
        </div>
        
        <!-- Foto Principal -->
        <div class="gallery-main">
            <div class="gallery-main-image" id="mainImage" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&h=700&fit=crop');">
                <div class="gallery-main-caption" id="mainCaption">
                    <h3>Sala de Aula</h3>
                    <p>Ambientes modernos e climatizados para melhor aprendizagem</p>
                </div>
            </div>
        </div>
        
        <!-- Slider de Miniaturas -->
        <div class="gallery-thumbnails-wrapper">
            <button class="gallery-nav-btn gallery-nav-prev" id="prevBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            
            <div class="gallery-thumbnails" id="thumbnails">
                <div class="gallery-thumb active" data-image="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&h=700&fit=crop" data-title="Sala de Aula" data-description="Ambientes modernos e climatizados para melhor aprendizagem">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Sala de Aula</span>
                </div>
                
                <div class="gallery-thumb" data-image="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1200&h=700&fit=crop" data-title="Atividades Práticas" data-description="Aprendizado através da prática e experimentação">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Atividades Práticas</span>
                </div>
                
                <div class="gallery-thumb" data-image="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1200&h=700&fit=crop" data-title="Laboratório" data-description="Equipamentos modernos para desenvolvimento científico">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Laboratório</span>
                </div>
                
                <div class="gallery-thumb" data-image="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=1200&h=700&fit=crop" data-title="Biblioteca" data-description="Acervo completo para pesquisa e leitura">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Biblioteca</span>
                </div>
                
                <div class="gallery-thumb" data-image="https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=1200&h=700&fit=crop" data-title="Espaço Recreativo" data-description="Áreas amplas para recreação e socialização">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Espaço Recreativo</span>
                </div>
                
                <div class="gallery-thumb" data-image="https://images.unsplash.com/photo-1544256718-3bcf237f3974?w=1200&h=700&fit=crop" data-title="Atividades em Grupo" data-description="Trabalho colaborativo e desenvolvimento social">
                    <div class="thumb-image" style="background-image: url('https://images.unsplash.com/photo-1544256718-3bcf237f3974?w=400&h=300&fit=crop');"></div>
                    <span class="thumb-title">Atividades em Grupo</span>
                </div>
            </div>
            
            <button class="gallery-nav-btn gallery-nav-next" id="nextBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>
    </div>
</section>

<script>
// Galeria de Fotos Interativa com Autoplay
(function() {
    const mainImage = document.getElementById('mainImage');
    const mainCaption = document.getElementById('mainCaption');
    const thumbnails = document.querySelectorAll('.gallery-thumb');
    const thumbnailsContainer = document.getElementById('thumbnails');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    let currentIndex = 0;
    let autoplayInterval = null;
    let isAutoplayPaused = false;
    
    // Função para atualizar imagem principal
    function updateMainImage(thumb, index, isManual = false) {
        const image = thumb.dataset.image;
        const title = thumb.dataset.title;
        const description = thumb.dataset.description;
        
        // Animação de fade out
        mainImage.style.opacity = '0';
        
        setTimeout(() => {
            mainImage.style.backgroundImage = `url('${image}')`;
            mainCaption.querySelector('h3').textContent = title;
            mainCaption.querySelector('p').textContent = description;
            
            // Animação de fade in
            mainImage.style.opacity = '1';
        }, 300);
        
        // Atualizar active
        thumbnails.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
        
        currentIndex = index;
        
        // Scroll suave até a miniatura APENAS se for interação manual
        if (isManual) {
            thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    }
    
    // Função para avançar para próxima foto
    function nextSlide() {
        const newIndex = (currentIndex + 1) % thumbnails.length;
        updateMainImage(thumbnails[newIndex], newIndex);
    }
    
    // Iniciar autoplay
    function startAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
        }
        autoplayInterval = setInterval(() => {
            if (!isAutoplayPaused) {
                nextSlide();
            }
        }, 5000); // 5 segundos
    }
    
    // Pausar autoplay temporariamente
    function pauseAutoplay() {
        isAutoplayPaused = true;
        // Retomar após 10 segundos de inatividade
        setTimeout(() => {
            isAutoplayPaused = false;
        }, 10000);
    }
    
    // Click nas miniaturas
    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', () => {
            updateMainImage(thumb, index, true); // true = interação manual
            pauseAutoplay(); // Pausa ao interagir manualmente
        });
    });
    
    // Navegação com botões
    prevBtn.addEventListener('click', () => {
        const newIndex = (currentIndex - 1 + thumbnails.length) % thumbnails.length;
        updateMainImage(thumbnails[newIndex], newIndex, true); // true = interação manual
        pauseAutoplay(); // Pausa ao interagir manualmente
    });
    
    nextBtn.addEventListener('click', () => {
        const newIndex = (currentIndex + 1) % thumbnails.length;
        updateMainImage(thumbnails[newIndex], newIndex, true); // true = interação manual
        pauseAutoplay(); // Pausa ao interagir manualmente
    });
    
    // Navegação com teclado (setas)
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevBtn.click();
        } else if (e.key === 'ArrowRight') {
            nextBtn.click();
        }
    });
    
    // Pausar ao passar mouse sobre a galeria
    mainImage.addEventListener('mouseenter', () => {
        isAutoplayPaused = true;
    });
    
    mainImage.addEventListener('mouseleave', () => {
        isAutoplayPaused = false;
    });
    
    // Iniciar autoplay quando a página carregar
    startAutoplay();
    
    console.log('✅ Galeria: Autoplay iniciado (5s por foto)');
})();
</script>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            Pronto para matricular o seu filho?
        </h2>
        <p>Entre em contacto connosco e saiba como podemos ajudar no desenvolvimento académico dos seus filhos.<br>
        Agende uma visita e conheça as nossas instalações!</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/admissoes') ?>" class="btn btn-large btn-white">
                Agendar Visita
            </a>
            <a href="<?= whatsappUrl($schoolSettings['school_whatsapp'] ?? '+258879128683', 'Olá! Gostaria de saber mais sobre o nível ' . $course['title'] . '.') ?>" 
               target="_blank" 
               class="btn btn-large btn-secondary">
                Falar no WhatsApp
            </a>
        </div>
    </div>
</section>

<style>
/* ===== HERO SECTION ===== */
.course-hero {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 3rem;
}

.course-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
    animation: pulse 15s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.course-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.2);
}

.course-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    max-width: 900px;
    margin: 0 auto;
}

.hero-top-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateX(-5px);
}

.course-level-badge {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    background: rgba(255, 255, 255, 0.95);
    color: #667eea;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.course-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.course-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    line-height: 1.8;
    opacity: 0.95;
    max-width: 700px;
    margin: 0 auto;
}

/* ===== COURSE DETAIL CARDS ===== */
.course-detail-card {
    background: var(--white);
    border-radius: 16px;
    padding: 1.75rem;
    border: 1px solid var(--gray-100);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.course-detail-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

/* Card de Informações (azul) */
.course-info-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
}

.course-info-card h2,
.course-info-card span,
.course-info-card strong,
.course-info-card p {
    color: white !important;
}

.course-info-card svg {
    stroke: white !important;
}

/* ===== GALERIA DE FOTOS ===== */
.gallery-section {
    padding: 3rem 0;
    background: linear-gradient(to bottom, #f9fafb 0%, #ffffff 100%);
}

.section-header-center {
    text-align: center;
    margin-bottom: 2.5rem;
}

.section-header-center .section-title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.125rem;
    color: var(--gray-600);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Foto Principal */
.gallery-main {
    margin-bottom: 1.5rem;
}

.gallery-main-image {
    width: 100%;
    height: 500px;
    background-size: cover;
    background-position: center;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    transition: opacity 0.3s ease;
}

.gallery-main-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 60%, transparent 100%);
    padding: 2rem 2rem 1.5rem;
    color: white;
}

.gallery-main-caption h3 {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
}

.gallery-main-caption p {
    font-size: 1.125rem;
    opacity: 0.95;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
}

/* Slider de Miniaturas */
.gallery-thumbnails-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.gallery-nav-btn {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: white;
    border: 2px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    z-index: 2;
}

.gallery-nav-btn:hover {
    background: var(--primary);
    border-color: var(--primary);
    transform: scale(1.1);
}

.gallery-nav-btn:hover svg {
    stroke: white;
}

.gallery-nav-btn svg {
    stroke: var(--gray-600);
    transition: stroke 0.3s ease;
}

.gallery-thumbnails {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 0.75rem 0;
    scrollbar-width: none;
}

.gallery-thumbnails::-webkit-scrollbar {
    display: none;
}

.gallery-thumb {
    flex-shrink: 0;
    width: 180px;
    cursor: pointer;
    border-radius: 12px;
    overflow: hidden;
    border: 3px solid transparent;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.gallery-thumb:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.gallery-thumb.active {
    border-color: var(--primary);
    box-shadow: 0 8px 25px rgba(91, 104, 244, 0.3);
}

.thumb-image {
    width: 100%;
    height: 120px;
    background-size: cover;
    background-position: center;
    transition: transform 0.3s ease;
}

.gallery-thumb:hover .thumb-image {
    transform: scale(1.1);
}

.thumb-title {
    display: block;
    padding: 0.625rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-800);
    text-align: center;
    background: white;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .course-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .course-detail-card {
        padding: 1.25rem;
    }
    
    .subjects-grid {
        grid-template-columns: 1fr !important;
    }
    
    .gallery-section {
        padding: 3rem 0;
    }
    
    .gallery-main-image {
        height: 350px;
        border-radius: 16px;
    }
    
    .gallery-main-caption {
        padding: 2rem 1.5rem 1.5rem;
    }
    
    .gallery-main-caption h3 {
        font-size: 1.5rem;
    }
    
    .gallery-main-caption p {
        font-size: 1rem;
    }
    
    .gallery-nav-btn {
        width: 40px;
        height: 40px;
    }
    
    .gallery-thumb {
        width: 150px;
    }
    
    .thumb-image {
        height: 100px;
    }
}

@media (max-width: 480px) {
    .course-hero {
        padding: 3rem 0 2rem;
    }
    
    .btn-back {
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
    }
}
</style>
