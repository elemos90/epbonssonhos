<!-- Hero Section Modern -->
<section class="honor-hero">
    <div class="honor-hero-overlay"></div>
    <div class="container">
        <div class="honor-hero-content">
            <div class="honor-hero-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="7"></circle>
                    <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                </svg>
            </div>
            <h1 class="honor-hero-title">Quadro de Honra</h1>
            <p class="honor-hero-subtitle">Celebrando a excelência dos nossos alunos</p>
        </div>
    </div>
</section>

<!-- Filters Modern -->
<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <div class="honor-filters-modern">
            <div class="honor-filters-row">
                <div class="honor-filter-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <select id="yearFilter" class="honor-filter-select">
                        <?php
                        $currentYear = date('Y');
                        for ($year = $currentYear; $year >= $currentYear - 3; $year--):
                        ?>
                            <option value="<?= $year ?>" <?= (isset($_GET['year']) && $_GET['year'] == $year) || (!isset($_GET['year']) && $year == $currentYear) ? 'selected' : '' ?>><?= $year ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="honor-filter-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <select id="periodFilter" class="honor-filter-select">
                        <option value="">Todos os Períodos</option>
                        <option value="1T" <?= (isset($_GET['period']) && $_GET['period'] === '1T') ? 'selected' : '' ?>>1º Trimestre</option>
                        <option value="2T" <?= (isset($_GET['period']) && $_GET['period'] === '2T') ? 'selected' : '' ?>>2º Trimestre</option>
                        <option value="3T" <?= (isset($_GET['period']) && $_GET['period'] === '3T') ? 'selected' : '' ?>>3º Trimestre</option>
                        <option value="ANUAL" <?= (isset($_GET['period']) && $_GET['period'] === 'ANUAL') ? 'selected' : '' ?>>Anual</option>
                    </select>
                </div>
                
                <div class="honor-filter-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                    </svg>
                    <select id="levelFilter" class="honor-filter-select">
                        <option value="">Todos os Níveis</option>
                        <option value="Pre" <?= (isset($_GET['level']) && $_GET['level'] === 'Pre') ? 'selected' : '' ?>>Pré-Escolar</option>
                        <option value="EP1" <?= (isset($_GET['level']) && $_GET['level'] === 'EP1') ? 'selected' : '' ?>>EP1</option>
                        <option value="EP2" <?= (isset($_GET['level']) && $_GET['level'] === 'EP2') ? 'selected' : '' ?>>EP2</option>
                        <option value="ESG1" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG1') ? 'selected' : '' ?>>ESG1</option>
                        <option value="ESG2" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG2') ? 'selected' : '' ?>>ESG2</option>
                    </select>
                </div>
                
                <div class="honor-filter-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="7"></circle>
                        <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                    </svg>
                    <select id="distinctionFilter" class="honor-filter-select">
                        <option value="">Todas as Distinções</option>
                        <option value="academico" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'academico') ? 'selected' : '' ?>>Académico</option>
                        <option value="civico" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'civico') ? 'selected' : '' ?>>Cívico</option>
                        <option value="desporto" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'desporto') ? 'selected' : '' ?>>Desporto</option>
                        <option value="artes" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'artes') ? 'selected' : '' ?>>Artes</option>
                    </select>
                </div>
            </div>
            
            <div class="honor-filters-actions">
                <button class="btn-honor-filter" onclick="applyFilters()" style="background: #667eea !important; color: white !important;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                    </svg>
                    <span style="color: white !important;">Filtrar</span>
                </button>
                <a href="<?= $url('/quadro-honra/exportar/csv') ?>?<?= http_build_query($_GET) ?>" class="btn-honor-export">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Exportar CSV
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Honor Board Grid -->
<section class="section pt-0">
    <div class="container">
        <?php if (!empty($honorStudents)): ?>
            <div class="honor-grid">
                <?php foreach ($honorStudents as $student): ?>
                    <div class="honor-card-modern">
                        <?php if (!empty($student['photo'])): ?>
                            <div class="honor-photo-modern">
                                <img src="<?= $e($student['photo']) ?>" alt="<?= $e($student['student_name']) ?>" loading="lazy">
                                <div class="honor-photo-overlay"></div>
                            </div>
                        <?php else: ?>
                            <div class="honor-photo-placeholder-modern">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <div class="honor-content-modern">
                            <h3 class="honor-name-modern">
                                <?php 
                                $name = $e($student['student_name']);
                                if ($student['mask_lastname']) {
                                    $nameParts = explode(' ', $name);
                                    if (count($nameParts) > 1) {
                                        $name = $nameParts[0] . ' ' . substr($nameParts[count($nameParts) - 1], 0, 1) . '.';
                                    }
                                }
                                echo $name;
                                ?>
                            </h3>
                            
                            <div class="honor-info-modern">
                                <span class="honor-level-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                    </svg>
                                    <?= $e($student['level']) ?> - <?= $e($student['class']) ?>
                                </span>
                                <?php if (!empty($student['group_code'])): ?>
                                    <span class="honor-group-badge">Turma <?= $e($student['group_code']) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="honor-distinction-modern">
                                <span class="distinction-badge-modern distinction-<?= $e($student['distinction']) ?>">
                                    <?php if ($student['distinction'] === 'academico'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                        </svg>
                                        Académico
                                    <?php elseif ($student['distinction'] === 'civico'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                        Cívico
                                    <?php elseif ($student['distinction'] === 'desporto'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                            <path d="M2 12h20"></path>
                                        </svg>
                                        Desporto
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="7.5 4.21 12 6.81 16.5 4.21"></polyline>
                                            <polyline points="7.5 19.79 7.5 14.6 3 12"></polyline>
                                            <polyline points="21 12 16.5 14.6 16.5 19.79"></polyline>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        </svg>
                                        Artes
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($student['average'])): ?>
                                <div class="honor-average-modern">
                                    <div class="average-circle">
                                        <span class="average-number"><?= number_format($student['average'], 1) ?></span>
                                    </div>
                                    <span class="average-text">Média</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="honor-period-modern">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <?php
                                $periods = ['1T' => '1º Trimestre', '2T' => '2º Trimestre', '3T' => '3º Trimestre', 'ANUAL' => 'Anual'];
                                echo $periods[$student['period']] ?? $student['period'];
                                ?> <?= $student['year'] ?>
                            </div>
                            
                            <?php if (!empty($student['notes'])): ?>
                                <p class="honor-notes-modern"><?= $e($student['notes']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state-honor">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="7"></circle>
                    <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                </svg>
                <h3>Nenhum aluno no quadro de honra</h3>
                <p>Não há alunos listados no quadro de honra para os filtros selecionados.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- About Honor Board -->
<section class="section" style="background: var(--gray-50); padding: 4rem 0;">
    <div class="container">
        <div class="honor-about">
            <h2 class="honor-about-title">Sobre o Quadro de Honra</h2>
            <p class="honor-about-subtitle">O Quadro de Honra da Escola Privada Bons Sonhos reconhece e celebra os alunos que se destacam nas diversas áreas:</p>
            
            <div class="distinctions-grid">
                <div class="distinction-card">
                    <div class="distinction-icon-modern">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <h3>Distinção Académica</h3>
                    <p>Alunos com excelente aproveitamento escolar e médias superiores a 16 valores.</p>
                </div>
                
                <div class="distinction-card">
                    <div class="distinction-icon-modern">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Distinção Cívica</h3>
                    <p>Alunos que demonstram valores de cidadania, solidariedade e espírito de equipa.</p>
                </div>
                
                <div class="distinction-card">
                    <div class="distinction-icon-modern">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                            <path d="M2 12h20"></path>
                        </svg>
                    </div>
                    <h3>Distinção Desportiva</h3>
                    <p>Alunos que se destacam em atividades desportivas e representam a escola em competições.</p>
                </div>
                
                <div class="distinction-card">
                    <div class="distinction-icon-modern">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="7.5 4.21 12 6.81 16.5 4.21"></polyline>
                            <polyline points="7.5 19.79 7.5 14.6 3 12"></polyline>
                            <polyline points="21 12 16.5 14.6 16.5 19.79"></polyline>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                    </div>
                    <h3>Distinção Artística</h3>
                    <p>Alunos com talentos excepcionais em música, artes visuais, teatro ou outras expressões artísticas.</p>
                </div>
            </div>
            
            <p class="honor-privacy-note">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <em>Nota: Alguns nomes aparecem parcialmente ocultos por motivos de privacidade, conforme autorização dos encarregados de educação.</em>
            </p>
        </div>
    </div>
</section>

<style>
/* ===== HONOR HERO ===== */
.honor-hero {
    position: relative;
    background: #667eea;
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 3rem;
}

.honor-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
}

.honor-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.honor-hero-icon {
    margin: 0 auto 1.5rem;
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.honor-hero-icon svg {
    stroke: white;
}

.honor-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.honor-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    opacity: 0.95;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== FILTERS MODERN ===== */
.honor-filters-modern {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
}

.honor-filters-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.honor-filter-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.honor-filter-group svg {
    color: var(--primary);
    flex-shrink: 0;
}

.honor-filter-select {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.9375rem;
    font-weight: 500;
    color: var(--gray-700);
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.honor-filter-select:hover {
    border-color: var(--primary);
}

.honor-filter-select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.honor-filters-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-honor-filter,
.btn-honor-export {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.75rem;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.9375rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-honor-filter {
    background: #667eea;
    color: white;
}

.btn-honor-filter:hover {
    background: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-honor-export {
    background: white;
    color: var(--gray-700);
    border: 2px solid var(--gray-200);
}

.btn-honor-export:hover {
    background: var(--gray-50);
    border-color: var(--primary);
    transform: translateY(-2px);
}

/* ===== HONOR GRID ===== */
.honor-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
}

/* ===== HONOR CARD MODERN ===== */
.honor-card-modern {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    transition: all 0.3s ease;
}

.honor-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.honor-photo-modern {
    position: relative;
    width: 100%;
    height: 280px;
    overflow: hidden;
}

.honor-photo-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.honor-photo-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.3), transparent);
}

.honor-photo-placeholder-modern {
    width: 100%;
    height: 280px;
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
}

.honor-photo-placeholder-modern svg {
    color: var(--gray-400);
}

.honor-content-modern {
    padding: 1.5rem;
}

.honor-name-modern {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.honor-info-modern {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.honor-level-badge,
.honor-group-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: var(--gray-100);
    color: var(--gray-700);
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.honor-level-badge svg {
    flex-shrink: 0;
}

.honor-distinction-modern {
    margin-bottom: 1rem;
}

.distinction-badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 700;
}

.distinction-badge-modern svg {
    flex-shrink: 0;
}

.distinction-badge-modern.distinction-academico {
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
}

.distinction-badge-modern.distinction-civico {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
}

.distinction-badge-modern.distinction-desporto {
    background: rgba(249, 115, 22, 0.1);
    color: #ea580c;
}

.distinction-badge-modern.distinction-artes {
    background: rgba(168, 85, 247, 0.1);
    color: #9333ea;
}

.honor-average-modern {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 1rem;
    background: var(--gray-50);
    border-radius: 10px;
}

.average-circle {
    width: 56px;
    height: 56px;
    background: #667eea;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.average-number {
    font-size: 1.5rem;
    font-weight: 900;
    color: white;
}

.average-text {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-700);
}

.honor-period-modern {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-600);
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.honor-period-modern svg {
    color: var(--gray-400);
    flex-shrink: 0;
}

.honor-notes-modern {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    font-style: italic;
    margin: 0;
}

/* ===== EMPTY STATE ===== */
.empty-state-honor {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-state-honor svg {
    color: var(--gray-300);
    margin-bottom: 1.5rem;
}

.empty-state-honor h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.empty-state-honor p {
    font-size: 1rem;
    color: var(--gray-600);
    max-width: 500px;
    margin: 0 auto;
}

/* ===== ABOUT SECTION ===== */
.honor-about {
    text-align: center;
}

.honor-about-title {
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.honor-about-subtitle {
    font-size: 1.125rem;
    line-height: 1.7;
    color: var(--gray-600);
    max-width: 700px;
    margin: 0 auto 3rem;
}

.distinctions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.distinction-card {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    transition: all 0.3s ease;
}

.distinction-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.distinction-icon-modern {
    width: 64px;
    height: 64px;
    margin: 0 auto 1.5rem;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.distinction-icon-modern svg {
    color: var(--primary);
}

.distinction-card h3 {
    font-size: 1.125rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.distinction-card p {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    margin: 0;
}

.honor-privacy-note {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 10px;
    border: 1px solid var(--gray-200);
    font-size: 0.875rem;
    color: var(--gray-600);
}

.honor-privacy-note svg {
    color: var(--primary);
    flex-shrink: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .honor-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .honor-filters-modern {
        padding: 1.5rem;
    }
    
    .honor-filters-row {
        grid-template-columns: 1fr;
    }
    
    .honor-filters-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-honor-filter,
    .btn-honor-export {
        width: 100%;
        justify-content: center;
    }
    
    .honor-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .distinctions-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .honor-hero {
        padding: 2.5rem 0 2rem;
    }
    
    .honor-photo-modern,
    .honor-photo-placeholder-modern {
        height: 220px;
    }
    
    .honor-content-modern {
        padding: 1.25rem;
    }
}
</style>

<script>
function applyFilters() {
    const year = document.getElementById('yearFilter').value;
    const period = document.getElementById('periodFilter').value;
    const level = document.getElementById('levelFilter').value;
    const distinction = document.getElementById('distinctionFilter').value;
    
    let url = '<?= $url('/quadro-honra') ?>';
    const params = [];
    
    if (year) params.push('year=' + year);
    if (period) params.push('period=' + period);
    if (level) params.push('level=' + level);
    if (distinction) params.push('distinction=' + distinction);
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    window.location.href = url;
}
</script>
