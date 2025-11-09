<?php
define('ROOT_PATH', dirname(__DIR__));

echo "<h1>Debug Info</h1>";
echo "<pre>";
echo "ROOT_PATH: " . ROOT_PATH . "\n";
echo "Current Dir: " . __DIR__ . "\n";
echo "File: " . __FILE__ . "\n";
echo "\nView File Check:\n";
$viewPath = ROOT_PATH . '/app/Views/auth/change-password.php';
echo "Expected View Path: " . $viewPath . "\n";
echo "File Exists: " . (file_exists($viewPath) ? 'YES' : 'NO') . "\n";

if (file_exists($viewPath)) {
    echo "File Size: " . filesize($viewPath) . " bytes\n";
}

echo "\nPHP Info:\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "OPcache Enabled: " . (ini_get('opcache.enable') ? 'YES' : 'NO') . "\n";

echo "\n\nDirectory Contents:\n";
if (is_dir(ROOT_PATH . '/app/Views/auth')) {
    $files = scandir(ROOT_PATH . '/app/Views/auth');
    print_r($files);
}
echo "</pre>";
