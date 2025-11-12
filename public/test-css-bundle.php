<?php
/**
 * Teste do CSS Bundle Consolidado
 * Verifica se todos os estilos estão carregando corretamente
 */

define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');

$bundleFile = PUBLIC_PATH . '/assets/css/bundle.min.css';
$mapFile = PUBLIC_PATH . '/assets/css/bundle.map.json';

?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste CSS Bundle - EPBS</title>
    <link rel="stylesheet" href="/assets/css/bundle.min.css?v=<?= filemtime($bundleFile) ?>">
    <style>
        .test-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            font-family: 'Inter', sans-serif;
        }
        .test-section {
            margin-bottom: 3rem;
            padding: 2rem;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .test-section h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .status-ok {
            background: var(--success);
            color: white;
        }
        .status-error {
            background: var(--error);
            color: white;
        }
        .file-info {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 0.5rem;
            margin: 0.5rem 0;
        }
        .file-info dt {
            font-weight: 600;
            color: var(--gray-700);
        }
        .file-info dd {
            color: var(--gray-600);
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>🧪 Teste do CSS Bundle Consolidado</h1>
        <p>Verificação automática do carregamento de estilos</p>

        <!-- Status do Bundle -->
        <div class="test-section">
            <h2>📦 Status do Bundle</h2>
            <?php if (file_exists($bundleFile)): ?>
                <p><span class="status-badge status-ok">✓ BUNDLE OK</span></p>
                <dl class="file-info">
                    <dt>Arquivo:</dt>
                    <dd><?= basename($bundleFile) ?></dd>
                    
                    <dt>Tamanho:</dt>
                    <dd><?= number_format(filesize($bundleFile) / 1024, 2) ?> KB</dd>
                    
                    <dt>Última modificação:</dt>
                    <dd><?= date('Y-m-d H:i:s', filemtime($bundleFile)) ?></dd>
                    
                    <dt>Permissões:</dt>
                    <dd><?= substr(sprintf('%o', fileperms($bundleFile)), -4) ?></dd>
                </dl>
            <?php else: ?>
                <p><span class="status-badge status-error">✗ BUNDLE NÃO ENCONTRADO</span></p>
                <p>Execute: <code>php scripts/consolidate-css.php</code></p>
            <?php endif; ?>
        </div>

        <!-- Mapa de Consolidação -->
        <div class="test-section">
            <h2>🗺️ Mapa de Consolidação</h2>
            <?php if (file_exists($mapFile)): ?>
                <?php
                $map = json_decode(file_get_contents($mapFile), true);
                ?>
                <p><span class="status-badge status-ok">✓ MAPA OK</span></p>
                <dl class="file-info">
                    <dt>Gerado em:</dt>
                    <dd><?= $map['generated_at'] ?></dd>
                    
                    <dt>Arquivos consolidados:</dt>
                    <dd><?= $map['files_count'] ?></dd>
                    
                    <dt>Tamanho original:</dt>
                    <dd><?= $map['original_size_kb'] ?> KB</dd>
                    
                    <dt>Tamanho minificado:</dt>
                    <dd><?= $map['minified_size_kb'] ?> KB</dd>
                    
                    <dt>Redução:</dt>
                    <dd><strong><?= $map['reduction_percent'] ?>%</strong></dd>
                </dl>
            <?php else: ?>
                <p><span class="status-badge status-error">✗ MAPA NÃO ENCONTRADO</span></p>
            <?php endif; ?>
        </div>

        <!-- Teste de Componentes -->
        <div class="test-section">
            <h2>🎨 Teste de Componentes</h2>
            
            <h3>Botões</h3>
            <div style="display: flex; gap: 1rem; margin: 1rem 0;">
                <button class="btn btn-primary">Primário</button>
                <button class="btn btn-secondary">Secundário</button>
                <button class="btn btn-outline">Outline</button>
            </div>

            <h3>Cards</h3>
            <div class="cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin: 1rem 0;">
                <div class="card">
                    <div class="card-header">
                        <h4>Card de Teste</h4>
                    </div>
                    <div class="card-body">
                        <p>Este é um card de teste para verificar estilos.</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Card Hover</h4>
                    </div>
                    <div class="card-body">
                        <p>Passe o mouse sobre este card.</p>
                    </div>
                </div>
            </div>

            <h3>Alertas</h3>
            <div style="display: grid; gap: 1rem; margin: 1rem 0;">
                <div class="alert alert-success">✓ Sucesso - Tudo funcionando!</div>
                <div class="alert alert-warning">⚠ Aviso - Atenção necessária</div>
                <div class="alert alert-error">✗ Erro - Algo deu errado</div>
                <div class="alert alert-info">ℹ Info - Informação importante</div>
            </div>
        </div>

        <!-- Teste Dark Mode -->
        <div class="test-section">
            <h2>🌓 Teste Dark Mode</h2>
            <p>Tema atual: <span id="currentTheme">light</span></p>
            <button class="btn btn-primary" onclick="toggleTheme()">
                Alternar Modo Claro/Escuro
            </button>
        </div>

        <!-- Teste Responsivo -->
        <div class="test-section">
            <h2>📱 Teste Responsivo</h2>
            <p>Largura da janela: <span id="windowWidth"></span>px</p>
            <p>Breakpoint: <span id="breakpoint"></span></p>
            <div style="margin-top: 1rem;">
                <p><strong>Redimensione a janela para testar:</strong></p>
                <ul>
                    <li>Mobile: &lt; 768px</li>
                    <li>Tablet: 768px - 1024px</li>
                    <li>Desktop: &gt; 1024px</li>
                </ul>
            </div>
        </div>

        <!-- Checklist de Validação -->
        <div class="test-section">
            <h2>✅ Checklist de Validação</h2>
            <p>Marque os itens testados manualmente:</p>
            <ul style="list-style: none; padding: 0;">
                <li><input type="checkbox"> Homepage carrega corretamente</li>
                <li><input type="checkbox"> Modo claro/escuro funciona</li>
                <li><input type="checkbox"> Hero slider animado</li>
                <li><input type="checkbox"> Menu mobile responsivo</li>
                <li><input type="checkbox"> Calendário renderiza bem</li>
                <li><input type="checkbox"> Formulários estilizados</li>
                <li><input type="checkbox"> Back to top button visível</li>
                <li><input type="checkbox"> Dropdowns do header funcionam</li>
                <li><input type="checkbox"> Cards com hover effects</li>
                <li><input type="checkbox"> Footer bem formatado</li>
            </ul>
        </div>
    </div>

    <script>
        // Teste Dark Mode
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', newTheme);
            document.getElementById('currentTheme').textContent = newTheme;
        }

        // Mostrar tema atual
        document.getElementById('currentTheme').textContent = 
            document.documentElement.getAttribute('data-theme') || 'light';

        // Teste Responsivo
        function updateResponsiveInfo() {
            const width = window.innerWidth;
            document.getElementById('windowWidth').textContent = width;
            
            let breakpoint = 'Desktop (> 1024px)';
            if (width < 768) {
                breakpoint = 'Mobile (< 768px)';
            } else if (width < 1024) {
                breakpoint = 'Tablet (768px - 1024px)';
            }
            document.getElementById('breakpoint').textContent = breakpoint;
        }

        updateResponsiveInfo();
        window.addEventListener('resize', updateResponsiveInfo);
    </script>
</body>
</html>
