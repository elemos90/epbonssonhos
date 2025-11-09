<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Oferta Educativa</h1>
        <p class="page-subtitle">Conheça os nossos níveis de ensino e programas educativos</p>
    </div>
</section>

<!-- Courses Section -->
<section class="section">
    <div class="container">
        <?php if (!empty($courses)): ?>
            <div class="courses-list">
                <?php foreach ($courses as $course): ?>
                    <div class="course-detail-card">
                        <div class="course-header">
                            <div class="course-badge"><?= $e($course['level']) ?></div>
                            <h2><?= $e($course['title']) ?></h2>
                        </div>
                        
                        <div class="course-body">
                            <p class="course-description"><?= $e($course['description']) ?></p>
                            
                            <?php if (!empty($course['core_subjects_json'])): ?>
                                <?php $subjects = json_decode($course['core_subjects_json'], true); ?>
                                <?php if (is_array($subjects) && count($subjects) > 0): ?>
                                    <div class="course-section">
                                        <h3>📚 Disciplinas Principais</h3>
                                        <div class="subjects-grid">
                                            <?php foreach ($subjects as $subject): ?>
                                                <span class="subject-tag"><?= $e($subject) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if (!empty($course['skills_json'])): ?>
                                <?php $skills = json_decode($course['skills_json'], true); ?>
                                <?php if (is_array($skills) && count($skills) > 0): ?>
                                    <div class="course-section">
                                        <h3>💡 Competências Desenvolvidas</h3>
                                        <ul class="skills-list">
                                            <?php foreach ($skills as $skill): ?>
                                                <li><?= $e($skill) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <div class="course-actions">
                                <a href="<?= $url('/admissoes') ?>" class="btn btn-primary">
                                    Inscrever-se neste Nível
                                </a>
                                <a href="<?= $url('/contactos') ?>" class="btn btn-outline">
                                    Mais Informações
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Nenhum curso disponível no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Pronto para matricular o seu filho?</h2>
        <p>Entre em contacto connosco e saiba como podemos ajudar no desenvolvimento académico dos seus filhos.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/admissoes') ?>" class="btn btn-large btn-white">Inscrever-se Agora</a>
            <a href="<?= $url('/contactos') ?>" class="btn btn-large btn-secondary">Agendar Visita</a>
        </div>
    </div>
</section>
