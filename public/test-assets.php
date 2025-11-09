<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teste de Assets</title>
    
    <!-- Teste 1: Caminho absoluto completo -->
    <link rel="stylesheet" href="/epbonssonhos/public/assets/css/admin.css">
    
    <style>
        body { font-family: Arial; padding: 20px; }
        .test { padding: 15px; margin: 10px 0; border: 2px solid #333; }
        .success { background: #d4edda; border-color: #28a745; }
        .error { background: #f8d7da; border-color: #dc3545; }
        .info { background: #d1ecf1; border-color: #17a2b8; }
    </style>
</head>
<body>
    <h1>Teste de Carregamento de Assets</h1>
    
    <div class="test info">
        <h2>Informações do Sistema</h2>
        <p><strong>PHP Version:</strong> <?= PHP_VERSION ?></p>
        <p><strong>Server:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></p>
        <p><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' ?></p>
        <p><strong>Script Name:</strong> <?= $_SERVER['SCRIPT_NAME'] ?? 'Unknown' ?></p>
    </div>
    
    <div class="test info">
        <h2>Testes de Caminho</h2>
        
        <?php
        $cssPath = $_SERVER['DOCUMENT_ROOT'] . '/epbonssonhos/public/assets/css/admin.css';
        ?>
        
        <p><strong>Caminho completo do CSS:</strong><br><?= $cssPath ?></p>
        <p><strong>Arquivo existe?</strong> 
            <?php if (file_exists($cssPath)): ?>
                <span style="color: green;">✅ SIM</span>
            <?php else: ?>
                <span style="color: red;">❌ NÃO</span>
            <?php endif; ?>
        </p>
        
        <?php if (file_exists($cssPath)): ?>
            <p><strong>Tamanho:</strong> <?= filesize($cssPath) ?> bytes</p>
            <p><strong>Permissões:</strong> <?= substr(sprintf('%o', fileperms($cssPath)), -4) ?></p>
        <?php endif; ?>
    </div>
    
    <div class="test">
        <h2>Links de Teste Direto</h2>
        <ul>
            <li><a href="/epbonssonhos/public/assets/css/admin.css" target="_blank">
                /epbonssonhos/public/assets/css/admin.css
            </a></li>
            <li><a href="/epbonssonhos/public/assets/css/hero-admin.css" target="_blank">
                /epbonssonhos/public/assets/css/hero-admin.css
            </a></li>
        </ul>
        <p><em>Clique nos links acima. Se abrir o arquivo CSS, o problema é no helper PHP.</em></p>
    </div>
    
    <div class="test card">
        <div class="card-body">
            <h2>Teste de CSS Admin</h2>
            <p>Se este card tiver estilo (fundo branco, sombra), o CSS carregou!</p>
            <button class="btn btn-primary">Botão de Teste</button>
        </div>
    </div>
    
    <script>
        // Verificar carregamento de CSS
        window.addEventListener('load', function() {
            const links = document.querySelectorAll('link[rel="stylesheet"]');
            console.log('=== TESTE DE CSS ===');
            console.log('Total de CSS links:', links.length);
            
            links.forEach((link, index) => {
                fetch(link.href)
                    .then(res => {
                        const status = res.status;
                        const ok = res.ok;
                        console.log(`CSS ${index + 1}:`, link.href);
                        console.log('  Status:', status, ok ? '✅ OK' : '❌ ERRO');
                        
                        // Mostrar na página
                        const div = document.createElement('div');
                        div.className = 'test ' + (ok ? 'success' : 'error');
                        div.innerHTML = `
                            <h3>CSS ${index + 1}: ${ok ? '✅ Carregou' : '❌ Falhou'}</h3>
                            <p><strong>URL:</strong> ${link.href}</p>
                            <p><strong>Status:</strong> ${status}</p>
                        `;
                        document.body.appendChild(div);
                    })
                    .catch(err => {
                        console.error('Erro ao carregar CSS:', err);
                    });
            });
        });
    </script>
</body>
</html>
