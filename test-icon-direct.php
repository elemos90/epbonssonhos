<?php
// Teste direto do ícone sem JavaScript
define('ROOT_PATH', __DIR__);
require_once ROOT_PATH . '/app/Helpers/functions.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste Ícone Direto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 2rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .icon svg {
            display: block;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <h1>🧪 Teste Ícone SVG Direto (Sem JavaScript)</h1>
    
    <div class="test-box">
        <h2>Ícone gerado pelo PHP:</h2>
        <div style="font-size: 24px;">
            <?= icon('calendar', 32, 'icon-title') ?>
            <strong>Calendário Académico 2025</strong>
        </div>
    </div>
    
    <div class="test-box">
        <h2>HTML Gerado:</h2>
        <pre style="background: #f0f0f0; padding: 1rem; overflow-x: auto; font-size: 12px;"><?= htmlspecialchars(icon('calendar', 32, 'icon-title')) ?></pre>
    </div>
    
    <div class="test-box">
        <h2>Outros ícones:</h2>
        <div style="display: flex; gap: 1rem; font-size: 20px; align-items: center;">
            <?= icon('calendar', 32) ?>
            <?= icon('book-open', 32) ?>
            <?= icon('megaphone', 32) ?>
            <?= icon('users', 32) ?>
            <?= icon('mail', 32) ?>
            <?= icon('home', 32) ?>
        </div>
    </div>
    
    <div class="test-box">
        <h2>Status:</h2>
        <?php if (function_exists('icon')): ?>
            <p style="color: green;">✅ Função icon() está disponível</p>
        <?php else: ?>
            <p style="color: red;">❌ Função icon() NÃO encontrada</p>
        <?php endif; ?>
        
        <p><strong>Nota:</strong> Esta página <strong>NÃO</strong> precisa de JavaScript para funcionar!</p>
    </div>
</body>
</html>
