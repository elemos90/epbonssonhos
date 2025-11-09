<?php

namespace App\Core;

/**
 * Controlador Base
 */
class Controller
{
    protected $db;
    protected $config;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
        
        // Carregar config do arquivo global
        global $config;
        $this->config = $config;
    }
    
    /**
     * Renderizar view
     */
    protected function view($view, $data = [])
    {
        // Adicionar schoolSettings para todas as views
        if (!isset($data['schoolSettings'])) {
            $data['schoolSettings'] = $this->getSchoolSettings();
        }
        
        return View::render($view, $data);
    }
    
    /**
     * Obter configurações da escola
     */
    protected function getSchoolSettings()
    {
        try {
            require_once ROOT_PATH . '/app/Models/Setting.php';
            $settingModel = new \App\Models\Setting();
            return $settingModel->getAll();
        } catch (\Exception $e) {
            return [];
        }
    }
    
    /**
     * Redirecionar
     */
    protected function redirect($url, $statusCode = 302)
    {
        header("Location: " . $this->url($url), true, $statusCode);
        exit;
    }
    
    /**
     * Gerar URL
     */
    protected function url($path = '')
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        // Se está em subdiretório (Apache/XAMPP)
        if (strpos($scriptName, '/epbonssonhos/') !== false) {
            return '/epbonssonhos/' . ltrim($path, '/');
        }
        
        // Servidor embutido PHP ou configuração padrão
        $baseUrl = rtrim($this->config['app_url'], '/');
        $path = ltrim($path, '/');
        return $baseUrl . '/' . $path;
    }
    
    /**
     * Retornar JSON
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Validar CSRF token
     */
    protected function validateCsrf()
    {
        // Usar a função helper que já está implementada corretamente
        require_once __DIR__ . '/../Helpers/functions.php';
        
        if (!csrf_validate()) {
            http_response_code(403);
            die('CSRF token validation failed');
        }
    }
    
    /**
     * Verificar autenticação
     */
    protected function requireAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/admin/login');
        }
    }
    
    /**
     * Verificar permissão por role
     */
    protected function requireRole($roles)
    {
        $this->requireAuth();
        
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        $userRole = $_SESSION['user_role'] ?? '';
        
        if (!in_array($userRole, $roles)) {
            http_response_code(403);
            die('Acesso negado');
        }
    }
    
    /**
     * Obter usuário autenticado
     */
    protected function getAuthUser()
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }
    
    /**
     * Validar dados de input
     */
    protected function validate($data, $rules)
    {
        $errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $ruleList = explode('|', $ruleSet);
            $value = $data[$field] ?? null;
            
            foreach ($ruleList as $rule) {
                // Required
                if ($rule === 'required' && empty($value)) {
                    $errors[$field][] = "O campo {$field} é obrigatório";
                }
                
                // Email
                if ($rule === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "O campo {$field} deve ser um e-mail válido";
                }
                
                // Min length
                if (strpos($rule, 'min:') === 0) {
                    $min = (int)substr($rule, 4);
                    if (!empty($value) && strlen($value) < $min) {
                        $errors[$field][] = "O campo {$field} deve ter no mínimo {$min} caracteres";
                    }
                }
                
                // Max length
                if (strpos($rule, 'max:') === 0) {
                    $max = (int)substr($rule, 4);
                    if (!empty($value) && strlen($value) > $max) {
                        $errors[$field][] = "O campo {$field} deve ter no máximo {$max} caracteres";
                    }
                }
            }
        }
        
        return $errors;
    }
}
