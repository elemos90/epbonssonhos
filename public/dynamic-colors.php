<?php
/**
 * CSS Dinâmico de Cores
 * Gera variáveis CSS baseadas nas configurações da escola
 */

header('Content-Type: text/css; charset=UTF-8');

// Cache por 1 hora
header('Cache-Control: max-age=3600, public');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');

// Carregar configurações
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/Setting.php';

use App\Models\Setting;

$settingModel = new Setting();

// Obter cores (com fallback)
$primaryColor = $settingModel->get('school_primary_color', '#5B68F4');
$secondaryColor = $settingModel->get('school_secondary_color', '#10B981');

// Função para converter HEX para RGB
function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    return [
        'r' => hexdec(substr($hex, 0, 2)),
        'g' => hexdec(substr($hex, 2, 2)),
        'b' => hexdec(substr($hex, 4, 2))
    ];
}

// Função para gerar variações de cor
function generateColorVariations($color) {
    $rgb = hexToRgb($color);
    
    return [
        'base' => $color,
        'rgb' => "{$rgb['r']}, {$rgb['g']}, {$rgb['b']}",
        'light' => adjustBrightness($color, 20),
        'lighter' => adjustBrightness($color, 40),
        'dark' => adjustBrightness($color, -20),
        'darker' => adjustBrightness($color, -40),
    ];
}

// Função para ajustar brilho
function adjustBrightness($hex, $percent) {
    $rgb = hexToRgb($hex);
    
    $r = max(0, min(255, $rgb['r'] + ($rgb['r'] * $percent / 100)));
    $g = max(0, min(255, $rgb['g'] + ($rgb['g'] * $percent / 100)));
    $b = max(0, min(255, $rgb['b'] + ($rgb['b'] * $percent / 100)));
    
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}

$primary = generateColorVariations($primaryColor);
$secondary = generateColorVariations($secondaryColor);

?>
/* ============================================
   CORES DINÂMICAS DA ESCOLA
   Gerado automaticamente via /dynamic-colors.php
   ============================================ */

:root {
    /* Cor Primária */
    --primary: <?= $primary['base'] ?>;
    --primary-rgb: <?= $primary['rgb'] ?>;
    --primary-light: <?= $primary['light'] ?>;
    --primary-lighter: <?= $primary['lighter'] ?>;
    --primary-dark: <?= $primary['dark'] ?>;
    --primary-darker: <?= $primary['darker'] ?>;
    
    /* Cor Secundária */
    --secondary: <?= $secondary['base'] ?>;
    --secondary-rgb: <?= $secondary['rgb'] ?>;
    --secondary-light: <?= $secondary['light'] ?>;
    --secondary-lighter: <?= $secondary['lighter'] ?>;
    --secondary-dark: <?= $secondary['dark'] ?>;
    --secondary-darker: <?= $secondary['darker'] ?>;
    
    /* Gradientes */
    --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
    --gradient-mixed: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    --gradient-hero: linear-gradient(135deg, 
        rgba(var(--primary-rgb), 0.9) 0%, 
        rgba(var(--secondary-rgb), 0.8) 100%
    );
    
    /* Overlays */
    --overlay-primary: rgba(var(--primary-rgb), 0.1);
    --overlay-primary-medium: rgba(var(--primary-rgb), 0.3);
    --overlay-primary-strong: rgba(var(--primary-rgb), 0.6);
    --overlay-secondary: rgba(var(--secondary-rgb), 0.1);
    --overlay-secondary-medium: rgba(var(--secondary-rgb), 0.3);
    --overlay-secondary-strong: rgba(var(--secondary-rgb), 0.6);
}

/* Aplicar cores primárias */
.btn-primary,
.badge-primary,
.alert-primary {
    background: var(--primary) !important;
    border-color: var(--primary) !important;
}

.btn-primary:hover {
    background: var(--primary-dark) !important;
    border-color: var(--primary-dark) !important;
}

.btn-primary:active {
    background: var(--primary-darker) !important;
}

/* Aplicar cores secundárias */
.btn-secondary,
.badge-secondary,
.alert-secondary {
    background: var(--secondary) !important;
    border-color: var(--secondary) !important;
}

.btn-secondary:hover {
    background: var(--secondary-dark) !important;
    border-color: var(--secondary-dark) !important;
}

/* Links */
a {
    color: var(--primary);
}

a:hover {
    color: var(--primary-dark);
}

/* Hero Background Gradient (Mobile) */
@media (max-width: 768px) {
    .hero-background::after {
        background: linear-gradient(
            135deg,
            rgba(var(--primary-rgb), 0.75) 0%,
            rgba(var(--secondary-rgb), 0.65) 100%
        ) !important;
    }
}

/* Highlights */
.hero-title .highlight {
    color: var(--secondary) !important;
    text-shadow: 0 2px 12px rgba(var(--secondary-rgb), 0.5) !important;
}

/* Indicadores do Hero Slider */
.hero-indicator.active {
    background: var(--primary);
}

/* Botões CTA Flutuantes */
.cta-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;
}

.cta-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%) !important;
}

/* Course Icons */
.course-icon {
    background: var(--gradient-mixed);
}

/* Focus States */
input:focus,
textarea:focus,
select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.1);
}

/* Checkboxes e Radio Buttons */
input[type="checkbox"]:checked,
input[type="radio"]:checked {
    background-color: var(--primary);
    border-color: var(--primary);
}

/* Progress Bars */
.progress-bar {
    background-color: var(--primary);
}

/* Badges */
.badge {
    background-color: var(--primary);
}

/* Cards Hover */
.card:hover {
    border-color: var(--primary-light);
}

/* Loading Spinner */
.spinner {
    border-top-color: var(--primary);
}

/* Scrollbar (Webkit) */
::-webkit-scrollbar-thumb {
    background: var(--primary);
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}

/* Selection */
::selection {
    background: rgba(var(--primary-rgb), 0.2);
    color: var(--primary-darker);
}

::-moz-selection {
    background: rgba(var(--primary-rgb), 0.2);
    color: var(--primary-darker);
}
