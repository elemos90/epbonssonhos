<?php
/**
 * Router para PHP Built-in Server
 * Usar: php -S localhost:8000 -t public public/router.php
 */

// Apenas para servidor embutido
if (php_sapi_name() === 'cli-server') {
    $uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    
    // Remover barra inicial para construir caminho correto
    $path = __DIR__ . $uri;
    
    // Se for um arquivo estático e existe, servir diretamente
    if ($uri !== '/' && is_file($path)) {
        // Definir Content-Type correto
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'ico' => 'image/x-icon',
            'pdf' => 'application/pdf',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject'
        ];
        
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }
        
        return false; // Deixa o servidor embutido servir o arquivo
    }
    
    // Simular RewriteRule do Apache
    // Passa a URL como parâmetro para o index.php
    $url = trim($uri, '/');
    $_GET['url'] = $url;
}

// Todas as outras requisições vão para index.php
require __DIR__ . '/index.php';
