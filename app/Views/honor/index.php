<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Quadro de Honra</h1>
        <p class="page-subtitle">Celebrando a excelência dos nossos alunos</p>
    </div>
</section>

<!-- Filters -->
<section class="section pt-0">
    <div class="container">
        <div class="filters-bar">
            <div class="filter-group">
                <label for="yearFilter">Ano Lectivo:</label>
                <select id="yearFilter" class="filter-select">
                    <?php
                    $currentYear = date('Y');
                    for ($year = $currentYear; $year >= $currentYear - 3; $year--):
                    ?>
                        <option value="<?= $year ?>" <?= (isset($_GET['year']) && $_GET['year'] == $year) || (!isset($_GET['year']) && $year == $currentYear) ? 'selected' : '' ?>><?= $year ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="periodFilter">Período:</label>
                <select id="periodFilter" class="filter-select">
                    <option value="">Todos</option>
                    <option value="1T" <?= (isset($_GET['period']) && $_GET['period'] === '1T') ? 'selected' : '' ?>>1º Trimestre</option>
                    <option value="2T" <?= (isset($_GET['period']) && $_GET['period'] === '2T') ? 'selected' : '' ?>>2º Trimestre</option>
                    <option value="3T" <?= (isset($_GET['period']) && $_GET['period'] === '3T') ? 'selected' : '' ?>>3º Trimestre</option>
                    <option value="ANUAL" <?= (isset($_GET['period']) && $_GET['period'] === 'ANUAL') ? 'selected' : '' ?>>Anual</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="levelFilter">Nível:</label>
                <select id="levelFilter" class="filter-select">
                    <option value="">Todos</option>
                    <option value="Pre" <?= (isset($_GET['level']) && $_GET['level'] === 'Pre') ? 'selected' : '' ?>>Pré-Escolar</option>
                    <option value="EP1" <?= (isset($_GET['level']) && $_GET['level'] === 'EP1') ? 'selected' : '' ?>>EP1</option>
                    <option value="EP2" <?= (isset($_GET['level']) && $_GET['level'] === 'EP2') ? 'selected' : '' ?>>EP2</option>
                    <option value="ESG1" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG1') ? 'selected' : '' ?>>ESG1</option>
                    <option value="ESG2" <?= (isset($_GET['level']) && $_GET['level'] === 'ESG2') ? 'selected' : '' ?>>ESG2</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="distinctionFilter">Distinção:</label>
                <select id="distinctionFilter" class="filter-select">
                    <option value="">Todas</option>
                    <option value="academico" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'academico') ? 'selected' : '' ?>>Académico</option>
                    <option value="civico" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'civico') ? 'selected' : '' ?>>Cívico</option>
                    <option value="desporto" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'desporto') ? 'selected' : '' ?>>Desporto</option>
                    <option value="artes" <?= (isset($_GET['distinction']) && $_GET['distinction'] === 'artes') ? 'selected' : '' ?>>Artes</option>
                </select>
            </div>
            
            <button class="btn btn-secondary" onclick="applyFilters()">Filtrar</button>
            <a href="<?= $url('/quadro-honra/exportar/csv') ?>?<?= http_build_query($_GET) ?>" class="btn btn-outline">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Exportar CSV
            </a>
        </div>
    </div>
</section>

<!-- Honor Board Grid -->
<section class="section pt-0">
    <div class="container">
        <?php if (!empty($honorStudents)): ?>
            <div class="honor-grid">
                <?php foreach ($honorStudents as $student): ?>
                    <div class="honor-card">
                        <?php if (!empty($student['photo'])): ?>
                            <div class="honor-photo">
                                <img src="<?= $e($student['photo']) ?>" alt="<?= $e($student['student_name']) ?>" loading="lazy">
                            </div>
                        <?php else: ?>
                            <div class="honor-photo-placeholder">
                                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <div class="honor-content">
                            <h3 class="honor-name">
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
                            
                            <div class="honor-info">
                                <span class="honor-level"><?= $e($student['level']) ?> - <?= $e($student['class']) ?></span>
                                <?php if (!empty($student['group_code'])): ?>
                                    <span class="honor-group">Turma <?= $e($student['group_code']) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="honor-distinction">
                                <span class="distinction-badge distinction-<?= $e($student['distinction']) ?>">
                                    <?php
                                    $distinctions = [
                                        'academico' => '🎓 Académico',
                                        'civico' => '🤝 Cívico',
                                        'desporto' => '⚽ Desporto',
                                        'artes' => '🎨 Artes'
                                    ];
                                    echo $distinctions[$student['distinction']] ?? ucfirst($student['distinction']);
                                    ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($student['average'])): ?>
                                <div class="honor-average">
                                    <span class="average-label">Média:</span>
                                    <span class="average-value"><?= number_format($student['average'], 1) ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="honor-period">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <?php
                                $periods = ['1T' => '1º Trimestre', '2T' => '2º Trimestre', '3T' => '3º Trimestre', 'ANUAL' => 'Anual'];
                                echo $periods[$student['period']] ?? $student['period'];
                                ?> <?= $student['year'] ?>
                            </div>
                            
                            <?php if (!empty($student['notes'])): ?>
                                <p class="honor-notes"><?= $e($student['notes']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <h3>Nenhum aluno no quadro de honra</h3>
                <p>Não há alunos listados no quadro de honra para os filtros selecionados.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- About Honor Board -->
<section class="section bg-light">
    <div class="container">
        <div class="content-centered">
            <h2>Sobre o Quadro de Honra</h2>
            <p>O Quadro de Honra da Escola Privada Bons Sonhos reconhece e celebra os alunos que se destacam nas diversas áreas:</p>
            
            <div class="distinctions-info">
                <div class="distinction-info-item">
                    <div class="distinction-icon">🎓</div>
                    <h3>Distinção Académica</h3>
                    <p>Alunos com excelente aproveitamento escolar e médias superiores a 16 valores.</p>
                </div>
                
                <div class="distinction-info-item">
                    <div class="distinction-icon">🤝</div>
                    <h3>Distinção Cívica</h3>
                    <p>Alunos que demonstram valores de cidadania, solidariedade e espírito de equipa.</p>
                </div>
                
                <div class="distinction-info-item">
                    <div class="distinction-icon">⚽</div>
                    <h3>Distinção Desportiva</h3>
                    <p>Alunos que se destacam em atividades desportivas e representam a escola em competições.</p>
                </div>
                
                <div class="distinction-info-item">
                    <div class="distinction-icon">🎨</div>
                    <h3>Distinção Artística</h3>
                    <p>Alunos com talentos excepcionais em música, artes visuais, teatro ou outras expressões artísticas.</p>
                </div>
            </div>
            
            <p class="text-muted mt-4">
                <small><em>Nota: Alguns nomes aparecem parcialmente ocultos por motivos de privacidade, conforme autorização dos encarregados de educação.</em></small>
            </p>
        </div>
    </div>
</section>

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
