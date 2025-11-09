<?php
/**
 * Escola Privada Bons Sonhos - Entry Point
 * Bootstrap principal da aplicação
 */

// Servidor embutido: servir arquivos estáticos diretamente
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $path;
    
    if (is_file($file)) {
        // Servir arquivo estático
        return false;
    }
}

// Definir constantes
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Autoloader
require_once ROOT_PATH . '/app/Core/Autoloader.php';
spl_autoload_register(['App\Core\Autoloader', 'load']);

// Carregar funções auxiliares (helpers)
require_once ROOT_PATH . '/app/Helpers/functions.php';

// Carregar configurações
$config = require_once ROOT_PATH . '/config/app.php';
$dbConfig = require_once ROOT_PATH . '/config/database.php';

// Inicializar aplicação (já registra $GLOBALS['app'] internamente)
$app = new \App\Core\Application($config, $dbConfig);

// Executar aplicação
$app->run();
