<!-- Hero Section com Slider -->
<section class="hero">
    <?php if (!empty($heroSlides)): ?>
    <!-- Background Slider -->
    <div class="hero-background">
        <?php foreach ($heroSlides as $index => $slide): ?>
        <div class="hero-slide hero-slide-<?= $index ?> <?= $index === 0 ? 'active' : '' ?>" 
             style="background-image: url('<?= $asset($slide['background_image']) ?>')"
             data-side-image="<?= !empty($slide['side_image']) ? $asset($slide['side_image']) : '' ?>"
             data-bg-image="<?= $asset($slide['background_image']) ?>"></div>
        <?php endforeach; ?>
    </div>
    
    <!-- CSS Inline para mobile - side images específicas -->
    <style>
    @media (max-width: 768px) {
        <?php foreach ($heroSlides as $index => $slide): ?>
            <?php if (!empty($slide['side_image'])): ?>
        .hero-slide-<?= $index ?> {
            background-image: url('<?= $asset($slide['side_image']) ?>') !important;
            background-size: cover !important;
            background-position: center !important;
        }
            <?php endif; ?>
        <?php endforeach; ?>
    }
    </style>
    
    <!-- Script inline para trocar background em mobile IMEDIATAMENTE -->
    <script>
    (function() {
        if (window.innerWidth <= 768) {
            console.log('📱 [Hero Mobile] Detectado mobile, aplicando side images...');
            console.log('📱 [Hero Mobile] Window width:', window.innerWidth);
            
            var slides = document.querySelectorAll('.hero-slide');
            console.log('📱 [Hero Mobile] Slides encontrados:', slides.length);
            
            slides.forEach(function(slide, index) {
                var sideImageRaw = slide.getAttribute('data-side-image');
                console.log('📱 Slide ' + index + ' - data-side-image RAW:', sideImageRaw);
                
                if (sideImageRaw && sideImageRaw.trim() !== '') {
                    // Corrigir URL removendo /public/ se existir
                    var sideImage = sideImageRaw.replace('/public/', '/');
                    console.log('📱 Slide ' + index + ' - URL corrigida:', sideImage);
                    
                    // FORÇAR aplicação com setProperty
                    slide.style.setProperty('background-image', "url('" + sideImage + "')", 'important');
                    slide.style.setProperty('background-size', 'cover', 'important');
                    slide.style.setProperty('background-position', 'center center', 'important');
                    slide.style.setProperty('background-repeat', 'no-repeat', 'important');
                    
                    // Verificar se foi aplicado
                    var appliedBg = window.getComputedStyle(slide).backgroundImage;
                    console.log('📱 Slide ' + index + ' - Background APLICADO:', appliedBg);
                    
                    if (appliedBg.indexOf(sideImage) === -1) {
                        console.error('❌ Slide ' + index + ' - Background NÃO foi aplicado corretamente!');
                    } else {
                        console.log('✅ Slide ' + index + ': Side image aplicada com sucesso!');
                    }
                } else {
                    console.warn('⚠️ Slide ' + index + ' - Sem side_image');
                }
            });
        } else {
            console.log('💻 [Hero Mobile] Desktop detectado (width: ' + window.innerWidth + '), mantendo background original');
        }
    })();
    </script>
    
    <?php foreach ($heroSlides as $index => $slide): ?>
    <div class="hero-container <?= $index === 0 ? 'active' : '' ?>" data-slide="<?= $index ?>">
        <div class="container">
            <div class="hero-content">
            <h1 class="hero-title">
                <?php 
                $title = $slide['title'];
                if (!empty($slide['title_highlight_1'])) {
                    $title = str_replace(
                        $slide['title_highlight_1'],
                        '<span class="highlight">' . $slide['title_highlight_1'] . '</span>',
                        $title
                    );
                }
                if (!empty($slide['title_highlight_2'])) {
                    $title = str_replace(
                        $slide['title_highlight_2'],
                        '<span class="highlight">' . $slide['title_highlight_2'] . '</span>',
                        $title
                    );
                }
                echo $title;
                ?>
            </h1>
            <p class="hero-subtitle"><?= $e($slide['subtitle']) ?></p>
            <div class="hero-buttons">
                <?php if (!empty($slide['button_1_text']) && !empty($slide['button_1_url'])): ?>
                <a href="<?= $url($slide['button_1_url']) ?>" 
                   class="btn btn-<?= $slide['button_1_style'] ?? 'primary' ?> btn-large">
                    <?= $e($slide['button_1_text']) ?>
                </a>
                <?php endif; ?>
                
                <?php if (!empty($slide['button_2_text']) && !empty($slide['button_2_url'])): ?>
                <a href="<?= $url($slide['button_2_url']) ?>" 
                   class="btn btn-<?= $slide['button_2_style'] ?? 'outline' ?> btn-large">
                    <?= $e($slide['button_2_text']) ?>
                </a>
                <?php endif; ?>
            </div>
            </div>
            <?php if (!empty($slide['side_image'])): ?>
            <div class="hero-image">
                <img src="<?= $asset($slide['side_image']) ?>" 
                     alt="<?= $e($slide['title']) ?>" 
                     loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    
    <!-- Slide Indicators -->
    <?php if (count($heroSlides) > 1): ?>
    <div class="hero-indicators">
        <?php foreach ($heroSlides as $index => $slide): ?>
        <button class="hero-indicator <?= $index === 0 ? 'active' : '' ?>" 
                data-slide="<?= $index ?>"
                aria-label="Slide <?= $index + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Fallback se não houver slides -->
    <div class="hero-background">
        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1920&h=1080&fit=crop')"></div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <span class="highlight">Melhor</span> Futuro Para <span class="highlight">Os Seus Filhos</span>
            </h1>
            <p class="hero-subtitle">Educação de qualidade alinhada ao programa curricular moçambicano, do Pré-Escolar ao Ensino Secundário.</p>
            <div class="hero-buttons">
                <a href="#niveis-ensino" class="btn btn-primary btn-large">Ver Níveis de Ensino</a>
                <a href="<?= $url('/admissoes') ?>" class="btn btn-outline btn-large">Inscrever-se</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- Níveis de Ensino -->
<section id="niveis-ensino" class="section courses-preview with-waves">
    <div class="section-blob"></div>
    <div class="container">
        <h2 class="section-title center">Níveis de Ensino</h2>
        <div class="cards-grid">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                <div class="course-card">
                    <div class="course-icon">
                        <span><?= strtoupper(substr($course['level'], 0, 3)) ?></span>
                    </div>
                    <h3><?= $e($course['title']) ?></h3>
                    <p><?= $e($course['description'] ?? 'Educação de qualidade alinhada ao currículo moçambicano.') ?></p>
                    <a href="<?= $url('/cursos/' . $course['level']) ?>" class="link-arrow">
                        Saiba mais <span aria-hidden="true">→</span>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhum nível de ensino disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Avisos Recentes -->
<?php if (!empty($recentNotices)): ?>
<section class="section notices-preview">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Avisos e Circulares</h2>
            <a href="<?= $url('/avisos') ?>" class="btn-text">Ver todos</a>
        </div>
        <div class="notices-grid">
            <?php foreach (array_slice($recentNotices, 0, 3) as $notice): ?>
            <article class="notice-card">
                <span class="notice-badge notice-<?= $notice['type'] ?>"><?= ucfirst($notice['type']) ?></span>
                <h3><a href="<?= $url('/avisos/' . $notice['id']) ?>"><?= $e($notice['title']) ?></a></h3>
                <p><?= $e(truncate($notice['summary'], 120)) ?></p>
                <div class="notice-meta">
                    <time><?= $formatDate($notice['created_at']) ?></time>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Próximos Eventos -->
<section class="section events-preview bg-light">
    <div class="container">
        <h2 class="section-title">Próximos Eventos</h2>
        <?php if (!empty($upcomingEvents)): ?>
        <div class="events-list">
            <?php foreach (array_slice($upcomingEvents, 0, 4) as $event): ?>
            <div class="event-item">
                <div class="event-date">
                    <span class="day"><?= date('d', strtotime($event['starts_at'])) ?></span>
                    <span class="month"><?= date('M', strtotime($event['starts_at'])) ?></span>
                </div>
                <div class="event-info">
                    <h4><?= $e($event['title']) ?></h4>
                    <p><?= $formatDateTime($event['starts_at'], 'd/m/Y H:i') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <p>Nenhum evento agendado no momento. Fique atento às próximas atualizações!</p>
        </div>
        <?php endif; ?>
        <div class="text-center mt-4">
            <a href="<?= $url('/calendario') ?>" class="btn btn-primary">Ver Calendário Completo</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>✨ Pronto para fazer parte da nossa família?</h2>
        <p>Agende uma visita e conheça as nossas instalações, corpo docente e proposta pedagógica inovadora.<br>
        Venha descobrir como preparamos os seus filhos para um futuro brilhante!</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/admissoes') ?>" class="btn btn-large btn-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                Agendar Visita
            </a>
            <a href="<?= whatsappUrl($schoolSettings['school_whatsapp'] ?? '+258879128683', 'Olá! Gostaria de saber mais sobre as matrículas.') ?>" 
               target="_blank" 
               class="btn btn-large btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Falar no WhatsApp
            </a>
        </div>
    </div>
</section>
