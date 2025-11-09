<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Corpo Docente</h1>
        <p class="page-subtitle">Conheça os nossos professores e equipa</p>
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
                <div class="teachers-section">
                    <h2 class="section-subtitle">Direção</h2>
                    <div class="teachers-grid">
                        <?php foreach ($direction as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($coordination)): ?>
                <div class="teachers-section">
                    <h2 class="section-subtitle">Coordenação Pedagógica</h2>
                    <div class="teachers-grid">
                        <?php foreach ($coordination as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($teaching)): ?>
                <div class="teachers-section">
                    <h2 class="section-subtitle">Docentes</h2>
                    <div class="teachers-grid">
                        <?php foreach ($teaching as $teacher): ?>
                            <?php include 'teacher-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <h3>Informação não disponível</h3>
                <p>Os dados do corpo docente serão publicados em breve.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Join Team CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Quer fazer parte da nossa equipa?</h2>
        <p>Estamos sempre à procura de profissionais dedicados e apaixonados pela educação.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/contactos') ?>" class="btn btn-large btn-white">Enviar Currículo</a>
        </div>
    </div>
</section>
