<?php
/**
 * Teste de Caminhos - Verificar se o .env está correto
 */

// Definir constantes
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Carregar configurações
$config = require_once ROOT_PATH . '/config/app.php';

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Caminhos - EPBS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .box {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .success {
            color: #10b981;
            font-weight: bold;
        }
        .error {
            color: #ef4444;
            font-weight: bold;
        }
        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 14px;
        }
        h1 {
            color: #2563eb;
        }
        h2 {
            color: #475569;
            font-size: 18px;
            margin-top: 20px;
        }
        .info {
            background: #dbeafe;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>🔍 Teste de Caminhos - Escola Privada Bons Sonhos</h1>
    
    <div class="box">
        <h2>1️⃣ Configuração do .env</h2>
        <p><strong>APP_URL:</strong> <code><?= htmlspecialchars($config['app_url']) ?></code></p>
        
        <?php if (strpos($config['app_url'], '/public') !== false): ?>
            <p class="success">✅ APP_URL está correto (contém /public)</p>
        <?php else: ?>
            <p class="error">❌ APP_URL está INCORRETO (falta /public no final)</p>
            <div class="info">
                <strong>Corrija no arquivo .env:</strong><br>
                Linha 6 deve ser: <code>APP_URL=http://localhost/epbonssonhos/public</code>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="box">
        <h2>2️⃣ Caminhos Gerados</h2>
        
        <?php
        $assetPath = rtrim($config['app_url'], '/') . '/assets/css/main.css';
        ?>
        
        <p><strong>Caminho CSS gerado:</strong><br>
        <code><?= htmlspecialchars($assetPath) ?></code></p>
        
        <p><strong>Testando se o arquivo existe:</strong></p>
        <?php
        $cssFile = PUBLIC_PATH . '/assets/css/main.css';
        if (file_exists($cssFile)): ?>
            <p class="success">✅ Arquivo CSS existe em: <code><?= htmlspecialchars($cssFile) ?></code></p>
            <p>Tamanho: <?= filesize($cssFile) ?> bytes</p>
        <?php else: ?>
            <p class="error">❌ Arquivo CSS NÃO encontrado em: <code><?= htmlspecialchars($cssFile) ?></code></p>
        <?php endif; ?>
    </div>
    
    <div class="box">
        <h2>3️⃣ Teste de Carregamento</h2>
        <p>Clique nos links abaixo para testar:</p>
        <ul>
            <li><a href="<?= $assetPath ?>" target="_blank">Abrir arquivo CSS</a> (deve mostrar código CSS)</li>
            <li><a href="<?= rtrim($config['app_url'], '/') ?>" target="_blank">Voltar para o site</a></li>
        </ul>
    </div>
    
    <div class="box">
        <h2>4️⃣ Instruções</h2>
        <ol>
            <li>Se o APP_URL estiver incorreto, edite o arquivo <code>.env</code></li>
            <li>Adicione <code>/public</code> no final da linha 6</li>
            <li>Salve o arquivo</li>
            <li>Recarregue esta página (F5)</li>
            <li>Se tudo estiver ✅, volte para o site principal</li>
        </ol>
    </div>
    
    <div class="box" style="background: #f8fafc; border: 2px solid #e2e8f0;">
        <h2>💡 Caminho Correto Esperado</h2>
        <p>O CSS deve carregar de:</p>
        <code style="display: block; padding: 10px; background: white;">
            http://localhost/epbonssonhos/public/assets/css/main.css
        </code>
    </div>
    
</body>
</html>
