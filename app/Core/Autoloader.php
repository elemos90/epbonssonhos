<?php

namespace App\Core;

/**
 * Autoloader PSR-4
 */
class Autoloader
{
    /**
     * Carrega automaticamente as classes
     */
    public static function load($className)
    {
        // Namespace base
        $prefix = 'App\\';
        
        // Verifica se a classe usa o namespace base
        if (strpos($className, $prefix) !== 0) {
            return;
        }
        
        // Obtém o nome relativo da classe
        $relativeClass = substr($className, strlen($prefix));
        
        // Converte namespace para caminho de arquivo
        $file = APP_PATH . '/' . str_replace('\\', '/', $relativeClass) . '.php';
        
        // Carrega o arquivo se existir
        if (file_exists($file)) {
            require_once $file;
        }
    }
}
