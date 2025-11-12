<!-- Page Header -->
<section class="courses-hero">
    <div class="courses-hero-overlay"></div>
    <div class="container">
        <div class="courses-hero-content">
            <h1 class="courses-hero-title">Níveis de Ensino</h1>
            <p class="courses-hero-subtitle">Conheça os nossos níveis de ensino e proposta pedagógica</p>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section class="section">
    <div class="container">
        <?php if (!empty($courses)): ?>
            <div class="courses-grid">
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <div class="course-card-header">
                            <span class="course-level-tag"><?= $e($course['level']) ?></span>
                            <h2 class="course-card-title"><?= $e($course['title']) ?></h2>
                            <p class="course-card-description"><?= $e($course['description']) ?></p>
                        </div>
                        
                        <div class="course-card-body">
                            <?php if (!empty($course['core_subjects_json'])): ?>
                                <?php $subjects = json_decode($course['core_subjects_json'], true); ?>
                                <?php if (is_array($subjects) && count($subjects) > 0): ?>
                                    <div class="course-info-section">
                                        <h3 class="info-section-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                                            Disciplinas Principais
                                        </h3>
                                        <div class="subjects-tags">
                                            <?php 
                                            $displaySubjects = array_slice($subjects, 0, 4);
                                            $hasMore = count($subjects) > 4;
                                            ?>
                                            <?php foreach ($displaySubjects as $subject): ?>
                                                <span class="subject-tag"><?= $e($subject) ?></span>
                                            <?php endforeach; ?>
                                            <?php if ($hasMore): ?>
                                                <span class="subject-tag more">+<?= count($subjects) - 4 ?> mais</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if (!empty($course['skills_json'])): ?>
                                <?php $skills = json_decode($course['skills_json'], true); ?>
                                <?php if (is_array($skills) && count($skills) > 0): ?>
                                    <div class="course-info-section">
                                        <h3 class="info-section-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                                            Competências (<?= count($skills) ?>)
                                        </h3>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="course-card-footer">
                            <a href="<?= $url('/cursos/' . $course['level']) ?>" class="btn-course-details">
                                <span>Ver Detalhes Completos</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                            <a href="<?= $url('/admissoes') ?>" class="btn btn-primary">
                                Inscrever-se
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.3; margin-bottom: 1rem;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                <p>Nenhum nível de ensino disponível no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            Pronto para matricular o seu filho?
        </h2>
        <p>Entre em contacto connosco e saiba como podemos ajudar no desenvolvimento académico dos seus filhos.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/admissoes') ?>" class="btn btn-large btn-white">Inscrever-se Agora</a>
            <a href="<?= $url('/contactos') ?>" class="btn btn-large btn-secondary">Agendar Visita</a>
        </div>
    </div>
</section>

<style>
/* ===== HERO SECTION ===== */
.courses-hero {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 3rem;
}

.courses-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    animation: heroFloat 20s ease-in-out infinite;
}

@keyframes heroFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.courses-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
}

.courses-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    max-width: 800px;
    margin: 0 auto;
}

.courses-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
    line-height: 1.2;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.courses-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    line-height: 1.6;
    opacity: 0.95;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== COURSES GRID ===== */
.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

/* ===== COURSE CARD ===== */
.course-card {
    background: var(--white);
    border-radius: 16px;
    border: 1px solid var(--gray-100);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--primary);
}

.course-card-header {
    padding: 1.75rem;
    background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    border-bottom: 1px solid var(--gray-100);
}

.course-level-tag {
    display: inline-block;
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
    color: white;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 1rem;
}

.course-card-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.course-card-description {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    margin: 0;
}

.course-card-body {
    padding: 1.75rem;
    flex: 1;
}

.course-info-section {
    margin-bottom: 1.5rem;
}

.course-info-section:last-child {
    margin-bottom: 0;
}

.info-section-title {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--gray-700);
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-section-title svg {
    stroke: var(--primary);
}

.subjects-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.subject-tag {
    display: inline-block;
    padding: 0.5rem 0.875rem;
    background: var(--gray-50);
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 600;
    transition: all 0.2s ease;
}

.subject-tag:hover {
    background: var(--primary-light);
    color: var(--primary);
    border-color: var(--primary);
}

.subject-tag.more {
    background: var(--primary-light);
    color: var(--primary);
    border-color: var(--primary);
}

.course-card-footer {
    padding: 1.5rem 1.75rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-100);
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.btn-course-details {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.875rem 1.5rem;
    background: white;
    color: var(--primary);
    border: 2px solid var(--primary);
    border-radius: 8px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9375rem;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-course-details:hover {
    background: var(--primary);
    color: white;
    transform: translateX(3px);
}

.btn-course-details svg {
    transition: transform 0.3s ease;
}

.btn-course-details:hover svg {
    transform: translateX(3px);
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--gray-600);
}

.empty-state p {
    font-size: 1.125rem;
    margin: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .courses-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .courses-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .course-card-header,
    .course-card-body {
        padding: 1.25rem;
    }
    
    .course-card-footer {
        padding: 1.25rem;
        flex-direction: column;
    }
    
    .btn-course-details {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .courses-hero {
        padding: 2.5rem 0 2rem;
    }
    
    .course-card-title {
        font-size: 1.25rem;
    }
}
</style>
