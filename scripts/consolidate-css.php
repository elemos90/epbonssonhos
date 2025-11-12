<?php
/**
 * Script de Consolidação e Minificação de CSS
 * Escola Privada Bons Sonhos
 * 
 * Consolida todos os arquivos CSS em um único arquivo otimizado
 */

define('ROOT_PATH', dirname(__DIR__));
define('CSS_DIR', ROOT_PATH . '/public/assets/css');
define('OUTPUT_FILE', CSS_DIR . '/bundle.min.css');
define('MAP_FILE', CSS_DIR . '/bundle.map.json');

// Ordem de carregamento dos arquivos CSS (do mais geral para o mais específico)
$cssFiles = [
    // Base
    'main.css',
    'responsive.css',
    
    // Componentes
    'components.css',
    'backgrounds.css',
    'improvements.css',
    
    // Calendário
    'calendar.css',
    'calendar-layout-fix.css',
    
    // Header e Navegação
    'header-fix.css',
    'header-dropdown.css',
    
    // Hero Section (todos os arquivos relacionados)
    'hero-dynamic.css',
    'hero-enhanced.css',
    'hero-soft-background.css',
    'hero-fullscreen.css',
    'hero-image-alignment.css',
    'hero-alignment-fix.css',
    'hero-mobile-enhanced.css',
    'hero-mobile-force.css',
    'hero-mobile-side-image-bg.css',
    'hero-mobile-center-fix.css',
    
    // Outros componentes
    'logo-enhanced.css',
    'courses-enhanced.css',
    'lucide-icons.css',
    
    // Fixes e ajustes
    'dark-mode-fixes.css',
    'back-to-top-fix.css',
    
    // Design system
    'no-gradients.css',
    'professional-compact.css',
    'sharp-professional.css',
];

/**
 * Minificar CSS
 */
function minifyCSS($css) {
    // Remover comentários
    $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
    
    // Remover espaços em branco desnecessários
    $css = preg_replace('/\s+/', ' ', $css);
    
    // Remover espaços ao redor de caracteres especiais
    $css = preg_replace('/\s*([{}:;,>+~\[\]])\s*/', '$1', $css);
    
    // Remover ponto e vírgula antes de fechar chave
    $css = preg_replace('/;}/', '}', $css);
    
    // Remover espaços no início e fim
    $css = trim($css);
    
    return $css;
}

/**
 * Processar arquivo CSS
 */
function processCSS($filePath, $minify = true) {
    if (!file_exists($filePath)) {
        echo "⚠️  Arquivo não encontrado: " . basename($filePath) . "\n";
        return '';
    }
    
    $content = file_get_contents($filePath);
    $size = filesize($filePath);
    
    echo "✓ Processado: " . str_pad(basename($filePath), 40) . " (" . number_format($size / 1024, 2) . " KB)\n";
    
    if ($minify) {
        $content = minifyCSS($content);
    }
    
    // Adicionar header identificando o arquivo original
    $header = "\n\n/* === " . basename($filePath) . " === */\n";
    
    return $header . $content;
}

/**
 * Gerar mapa de arquivos
 */
function generateMap($files, $outputSize, $originalSize) {
    $map = [
        'generated_at' => date('Y-m-d H:i:s'),
        'files_count' => count($files),
        'original_size_kb' => round($originalSize / 1024, 2),
        'minified_size_kb' => round($outputSize / 1024, 2),
        'reduction_percent' => round((1 - $outputSize / $originalSize) * 100, 2),
        'files' => $files
    ];
    
    return json_encode($map, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

// Início do processo
echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     CONSOLIDAÇÃO E MINIFICAÇÃO DE CSS                          ║\n";
echo "║     Escola Privada Bons Sonhos                                 ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$consolidatedCSS = "/* \n * ESCOLA PRIVADA BONS SONHOS - CSS BUNDLE CONSOLIDADO E MINIFICADO\n * Gerado automaticamente em: " . date('Y-m-d H:i:s') . "\n * Total de arquivos: " . count($cssFiles) . "\n */\n";

$totalOriginalSize = 0;
$processedFiles = [];

// Processar cada arquivo
foreach ($cssFiles as $file) {
    $filePath = CSS_DIR . '/' . $file;
    
    if (file_exists($filePath)) {
        $originalSize = filesize($filePath);
        $totalOriginalSize += $originalSize;
        
        $processedFiles[] = [
            'name' => $file,
            'size_kb' => round($originalSize / 1024, 2)
        ];
        
        $consolidatedCSS .= processCSS($filePath, true);
    }
}

// Salvar arquivo consolidado
file_put_contents(OUTPUT_FILE, $consolidatedCSS);
$finalSize = filesize(OUTPUT_FILE);

// Gerar mapa
$map = generateMap($processedFiles, $finalSize, $totalOriginalSize);
file_put_contents(MAP_FILE, $map);

// Relatório final
echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     RESULTADO DA CONSOLIDAÇÃO                                  ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "📦 Arquivos processados: " . count($processedFiles) . "\n";
echo "📏 Tamanho original: " . number_format($totalOriginalSize / 1024, 2) . " KB\n";
echo "📦 Tamanho final: " . number_format($finalSize / 1024, 2) . " KB\n";
echo "💾 Redução: " . round((1 - $finalSize / $totalOriginalSize) * 100, 2) . "%\n";
echo "✅ Arquivo gerado: bundle.min.css\n";
echo "📄 Mapa gerado: bundle.map.json\n\n";

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     PRÓXIMOS PASSOS                                            ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "1. Atualize o layout principal para usar bundle.min.css\n";
echo "2. Teste o carregamento em diferentes páginas\n";
echo "3. Verifique o modo claro/escuro\n";
echo "4. Valide a responsividade mobile\n\n";

echo "✨ Consolidação concluída com sucesso!\n\n";
