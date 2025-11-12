<!-- Hero Section -->
<section class="teachers-hero">
    <div class="teachers-hero-overlay"></div>
    <div class="container">
        <div class="teachers-hero-content">
            <div class="teachers-hero-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
            </div>
            <h1 class="teachers-hero-title">Nosso Corpo Docente</h1>
            <p class="teachers-hero-subtitle">Conheça a equipe de profissionais dedicados que transforma o ensino em excelência</p>
        </div>
    </div>
</section>

<!-- About Team Section -->
<section class="section" style="background: white; padding: 4rem 0;">
    <div class="container">
        <div class="team-about">
            <h2 class="team-about-title">A Equipe Pedagógica</h2>
            <div class="team-about-content">
                <p>Principal ativo da nossa instituição, o corpo docente da Escola Privada Bons Sonhos possui formação académica de excelência e vasta experiência, proporcionando aos nossos alunos aprendizado por meio de vivências diversificadas e formação integral.</p>
                <p>Os gestores pedagógicos dão suporte para que os professores possam estruturar aulas completas e imersão de conhecimento, utilizando a estrutura da nossa escola e das ferramentas de tecnologia educacionais mais atuais.</p>
                <p>Nossa equipe oferece suporte emocional e pedagógico aos nossos alunos, desde o Pré-Escolar até o Ensino Secundário Geral, reforçando no relacionamento diário os valores que nos norteiam.</p>
            </div>
        </div>
    </div>
</section>

<!-- Teachers Section -->
<section class="section">
    <div class="container">
        <?php if (!empty($teachers)): ?>
            <?php
            // Agrupar por cargo
            $direction = array_filter($teachers, fn($t) => $t['role'] === 'direcao');
            $coordination = array_filter($teachers, fn($t) => $t['role'] === 'coordenacao');
            $teaching = array_filter($teachers, fn($t) => $t['role'] === 'docente');
            ?>
            
            <?php if (!empty($direction)): ?>
                <div class="teachers-section-modern">
                    <div class="section-header-modern">
                        <div class="section-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="7"></circle>
                                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                            </svg>
                        </div>
                        <h2 class="section-title-modern">Direção</h2>
                        <p class="section-description">Liderança e visão estratégica para a excelência educacional</p>
                    </div>
                    <div class="teachers-grid-modern">
                        <?php foreach ($direction as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($coordination)): ?>
                <div class="teachers-section-modern">
                    <div class="section-header-modern">
                        <div class="section-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h2 class="section-title-modern">Coordenação Pedagógica</h2>
                        <p class="section-description">Suporte pedagógico e acompanhamento do processo educativo</p>
                    </div>
                    <div class="teachers-grid-modern">
                        <?php foreach ($coordination as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($teaching)): ?>
                <div class="teachers-section-modern">
                    <div class="section-header-modern">
                        <div class="section-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                        </div>
                        <h2 class="section-title-modern">Corpo Docente</h2>
                        <p class="section-description">Professores qualificados e comprometidos com a aprendizagem</p>
                    </div>
                    <div class="teachers-grid-modern">
                        <?php foreach ($teaching as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state-teachers">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <h3>Informação não disponível</h3>
                <p>Os dados do corpo docente serão publicados em breve.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Join Team CTA -->
<section class="teachers-cta">
    <div class="container">
        <div class="cta-content-modern">
            <div class="cta-icon-large">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
            <h2 class="cta-title-modern">Quer fazer parte da nossa equipa?</h2>
            <p class="cta-subtitle-modern">Estamos sempre à procura de profissionais dedicados e apaixonados pela educação para se juntarem à nossa equipe de excelência.</p>
            <div class="cta-actions">
                <a href="<?= $url('/contactos') ?>" class="btn-cta-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    Enviar Currículo
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== TEACHERS HERO ===== */
.teachers-hero {
    position: relative;
    background: #667eea;
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 0;
}

.teachers-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
}

.teachers-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.teachers-hero-icon {
    margin: 0 auto 1.5rem;
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.teachers-hero-icon svg {
    stroke: white;
}

.teachers-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.teachers-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    opacity: 0.95;
    max-width: 700px;
    margin: 0 auto;
}

/* ===== TEAM ABOUT ===== */
.team-about {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
}

.team-about-title {
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 2rem;
}

.team-about-content {
    text-align: left;
}

.team-about-content p {
    font-size: 1.0625rem;
    line-height: 1.8;
    color: var(--gray-600);
    margin-bottom: 1.5rem;
}

.team-about-content p:last-child {
    margin-bottom: 0;
}

/* ===== TEACHERS SECTIONS ===== */
.teachers-section-modern {
    margin-bottom: 4rem;
}

.section-header-modern {
    text-align: center;
    margin-bottom: 3rem;
}

.section-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-icon svg {
    color: var(--primary);
}

.section-title-modern {
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.section-description {
    font-size: 1.125rem;
    color: var(--gray-600);
    max-width: 600px;
    margin: 0 auto;
}

.teachers-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
}

/* ===== EMPTY STATE ===== */
.empty-state-teachers {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-state-teachers svg {
    color: var(--gray-300);
    margin-bottom: 1.5rem;
}

.empty-state-teachers h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.empty-state-teachers p {
    font-size: 1rem;
    color: var(--gray-600);
}

/* ===== CTA SECTION ===== */
.teachers-cta {
    background: var(--gray-50);
    padding: 5rem 0;
}

.cta-content-modern {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
}

.cta-icon-large {
    width: 96px;
    height: 96px;
    margin: 0 auto 2rem;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

.cta-icon-large svg {
    color: var(--primary);
}

.cta-title-modern {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.cta-subtitle-modern {
    font-size: 1.125rem;
    line-height: 1.7;
    color: var(--gray-600);
    margin-bottom: 2.5rem;
}

.cta-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.btn-cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2.5rem;
    background: #667eea;
    color: white;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.0625rem;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-cta-primary:hover {
    background: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-cta-primary svg {
    flex-shrink: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .teachers-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .teachers-grid-modern {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .section-header-modern {
        margin-bottom: 2rem;
    }
    
    .teachers-cta {
        padding: 3rem 0;
    }
}

@media (max-width: 480px) {
    .teachers-hero {
        padding: 2.5rem 0 2rem;
    }
    
    .team-about-content {
        text-align: left;
    }
}
</style>
