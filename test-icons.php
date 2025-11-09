<?php
// Test page para verificar ícones Lucide
define('ROOT_PATH', __DIR__);
require_once ROOT_PATH . '/app/Helpers/functions.php';
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste Lucide Icons</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: #f5f5f5;
        }
        .test-item {
            background: white;
            padding: 1.5rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .icon {
            display: inline-block;
            vertical-align: middle;
        }
        h1 { color: #333; }
        code {
            background: #f0f0f0;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.875rem;
        }
        .success { color: #10b981; }
        .error { color: #ef4444; }
    </style>
    <link rel="stylesheet" href="/epbonssonhos/public/assets/css/lucide-icons.css">
</head>
<body>
    <h1>🧪 Teste Lucide Icons</h1>
    
    <div class="test-item">
        <h2>1. Helper PHP Carregado?</h2>
        <?php if (function_exists('icon')): ?>
            <p class="success">✅ Função icon() está disponível</p>
        <?php else: ?>
            <p class="error">❌ Função icon() NÃO encontrada</p>
        <?php endif; ?>
    </div>
    
    <div class="test-item">
        <h2>2. Teste Básico - Ícone Calendar</h2>
        <p>Código: <code>&lt;?= icon('calendar', 32) ?&gt;</code></p>
        <p>Resultado: <?= icon('calendar', 32) ?></p>
    </div>
    
    <div class="test-item">
        <h2>3. Teste com Emoji - 📅</h2>
        <p>Código: <code>&lt;?= icon('📅', 32) ?&gt;</code></p>
        <p>Resultado: <?= icon('📅', 32) ?></p>
    </div>
    
    <div class="test-item">
        <h2>4. Teste Inline</h2>
        <p>
            Texto com ícone <?= icon_inline('book-open') ?> inline no meio.
        </p>
    </div>
    
    <div class="test-item">
        <h2>5. Teste Button</h2>
        <button style="padding: 0.5rem 1rem; border: none; background: #3b82f6; color: white; border-radius: 6px; cursor: pointer;">
            <?= icon_button('plus') ?>
            Adicionar
        </button>
    </div>
    
    <div class="test-item">
        <h2>6. Teste Badge</h2>
        <?= icon_badge('graduation-cap', 48, 'primary') ?>
    </div>
    
    <div class="test-item">
        <h2>7. Múltiplos Ícones</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <?= icon('calendar', 24) ?>
            <?= icon('book-open', 24) ?>
            <?= icon('megaphone', 24) ?>
            <?= icon('users', 24) ?>
            <?= icon('mail', 24) ?>
            <?= icon('home', 24) ?>
            <?= icon('search', 24) ?>
            <?= icon('heart', 24) ?>
        </div>
    </div>
    
    <div class="test-item">
        <h2>8. HTML Gerado</h2>
        <p>Inspecione o console do navegador (F12) para ver logs do Lucide.</p>
        <pre style="background: #f0f0f0; padding: 1rem; border-radius: 4px; overflow-x: auto;"><?= htmlspecialchars(icon('calendar', 24)) ?></pre>
    </div>

    <!-- Lucide CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Inicialização -->
    <script>
        console.log('=== TESTE LUCIDE ICONS ===');
        
        // Verificar se Lucide está carregado
        if (typeof lucide === 'undefined') {
            console.error('❌ Lucide não foi carregado!');
        } else {
            console.log('✅ Lucide carregado:', lucide);
        }
        
        // Contar ícones
        const icons = document.querySelectorAll('[data-lucide]');
        console.log('📊 Total de ícones encontrados:', icons.length);
        
        // Listar ícones
        icons.forEach((icon, index) => {
            const iconName = icon.getAttribute('data-lucide');
            console.log(`  ${index + 1}. ${iconName}`);
        });
        
        // Inicializar
        if (typeof lucide !== 'undefined') {
            try {
                lucide.createIcons();
                console.log('✅ lucide.createIcons() executado');
                
                // Verificar após 100ms
                setTimeout(() => {
                    const svgs = document.querySelectorAll('[data-lucide] svg');
                    console.log('📊 SVGs criados:', svgs.length);
                    
                    if (svgs.length === 0) {
                        console.error('⚠️ Nenhum SVG foi criado!');
                        console.error('Possíveis causas:');
                        console.error('1. Lucide não reconhece os nomes dos ícones');
                        console.error('2. Atributos data-lucide incorretos');
                        console.error('3. Versão do Lucide incompatível');
                    } else {
                        console.log('✅ Ícones renderizados com sucesso!');
                    }
                }, 100);
                
            } catch (error) {
                console.error('❌ Erro ao criar ícones:', error);
            }
        }
    </script>
</body>
</html>
