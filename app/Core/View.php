<?php

namespace App\Core;

/**
 * Motor de Views
 */
class View
{
    /**
     * Renderizar view
     */
    public static function render($view, $data = [])
    {
        // Extrair dados para variáveis
        extract($data);
        
        // Variável para rota atual (para menus ativos)
        $currentRoute = $_SERVER['REQUEST_URI'] ?? '/';
        $currentRoute = parse_url($currentRoute, PHP_URL_PATH);
        
        // Carregar configuração global
        global $config;
        
        // Carregar helpers
        require_once ROOT_PATH . '/app/Helpers/functions.php';
        
        // Gerar CSRF token se não existir
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        // Helpers disponíveis em todas as views
        $helpers = [
            'url' => function($path = '') use ($config) {
                $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
                
                // Se está em subdiretório (Apache/XAMPP)
                if (strpos($scriptName, '/epbonssonhos/') !== false) {
                    return '/epbonssonhos/' . ltrim($path, '/');
                }
                
                // Servidor embutido PHP ou configuração padrão
                return rtrim($config['app_url'], '/') . '/' . ltrim($path, '/');
            },
            'asset' => function($path) use ($config) {
                // Detectar se está usando servidor embutido ou Apache
                $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
                $path = ltrim($path, '/');
                
                // Se o caminho começa com 'uploads/', retornar caminho de uploads
                if (strpos($path, 'uploads/') === 0) {
                    if (strpos($scriptName, '/epbonssonhos/') !== false) {
                        return '/epbonssonhos/public/' . $path;
                    }
                    return '/' . $path;
                }
                
                // Se está em subdiretório (Apache/XAMPP)
                if (strpos($scriptName, '/epbonssonhos/') !== false) {
                    return '/epbonssonhos/public/assets/' . $path;
                }
                
                // Servidor embutido PHP (-t public)
                // Assets estão em public/assets/
                return '/assets/' . $path;
            },
            'csrf' => function() use ($config) {
                // Usar as funções helper ao invés de acessar diretamente a sessão
                require_once __DIR__ . '/../Helpers/functions.php';
                return csrf_field();
            },
            'old' => function($field, $default = '') {
                return $_SESSION['old'][$field] ?? $default;
            },
            'error' => function($field) {
                if (!isset($_SESSION['errors'][$field])) {
                    return '';
                }
                $error = $_SESSION['errors'][$field];
                $message = is_array($error) ? $error[0] : $error;
                return $message ? '<span class="form-error">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</span>' : '';
            },
            'errors' => function($field) {
                return isset($_SESSION['errors'][$field]);
            },
            'hasError' => function($field) {
                return isset($_SESSION['errors'][$field]);
            },
            'flash' => function($key, $clear = false) {
                $message = $_SESSION['flash'][$key] ?? '';
                // Só limpa se solicitado explicitamente
                if ($clear && $message) {
                    unset($_SESSION['flash'][$key]);
                }
                return $message;
            },
            'auth' => function() {
                if (!isset($_SESSION['user_id'])) {
                    return null;
                }
                return [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'email' => $_SESSION['user_email'],
                    'role' => $_SESSION['user_role']
                ];
            },
            'e' => function($string) {
                return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
            },
            'formatDate' => function($date, $format = 'd/m/Y') {
                if (!$date) return '';
                return date($format, strtotime($date));
            },
            'formatDateTime' => function($datetime, $format = 'd/m/Y H:i') {
                if (!$datetime) return '';
                return date($format, strtotime($datetime));
            }
        ];
        
        // Tornar helpers disponíveis
        extract($helpers);
        
        // Caminho do arquivo de view
        $viewPath = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View {$view} not found at {$viewPath}");
        }
        
        // Determinar se usa layout (admin vs frontend)
        $useLayout = !isset($data['no_layout']) || $data['no_layout'] === false;
        $layout = $data['layout'] ?? (strpos($view, 'admin.') === 0 ? 'layouts.admin' : 'layouts.main');
        
        if ($useLayout && $layout) {
            // Renderizar view dentro do layout
            ob_start();
            include $viewPath;
            $viewContent = ob_get_clean();
            
            $layoutPath = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $layout) . '.php';
            if (file_exists($layoutPath)) {
                $content = $viewContent;
                include $layoutPath;
            } else {
                echo $viewContent;
            }
        } else {
            // Renderizar view diretamente
            include $viewPath;
        }
        
        // Limpar dados temporários da sessão
        unset($_SESSION['old'], $_SESSION['errors']);
    }
}
