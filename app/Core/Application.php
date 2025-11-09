<?php

namespace App\Core;

/**
 * Classe principal da aplicação
 */
class Application
{
    protected $config;
    protected $dbConfig;
    protected $db;
    protected $router;
    
    public function __construct($config, $dbConfig)
    {
        $this->config = $config;
        $this->dbConfig = $dbConfig;
        
        // Tornar instância disponível globalmente LOGO NO INÍCIO
        $GLOBALS['app'] = $this;
        $GLOBALS['config'] = $config;
        
        // Configurar timezone
        date_default_timezone_set($config['timezone']);
        
        // Configurar sessão ANTES de iniciar
        $this->configureSession();
        
        // Conectar ao banco de dados
        $this->db = Database::getInstance($dbConfig);
        
        // Inicializar roteador
        $this->router = new Router();
        
        // Carregar rotas
        $this->loadRoutes();
        
        // Carregar configurações da escola do banco
        $this->loadSchoolSettings();
    }
    
    /**
     * Configurar sessão
     */
    protected function configureSession()
    {
        $sessionConfig = $this->config['session'];
        
        // Verificar se a sessão já não foi iniciada
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.gc_maxlifetime', $sessionConfig['lifetime']);
            ini_set('session.cookie_httponly', $sessionConfig['cookie_httponly']);
            ini_set('session.cookie_secure', $sessionConfig['cookie_secure']);
            ini_set('session.cookie_samesite', $sessionConfig['cookie_samesite']);
            
            session_name($sessionConfig['cookie_name']);
            session_start();
        }
        
        // Regenerar ID da sessão periodicamente
        if (!isset($_SESSION['last_regeneration'])) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    
    /**
     * Carregar configurações da escola do banco
     */
    protected function loadSchoolSettings()
    {
        try {
            $settings = $this->db->query("SELECT `key`, `value` FROM settings")->fetchAll();
            foreach ($settings as $setting) {
                $this->config['school'][$setting['key']] = $setting['value'];
            }
        } catch (\PDOException $e) {
            // Se a tabela não existir ainda, ignora
        }
    }
    
    /**
     * Carregar rotas
     */
    protected function loadRoutes()
    {
        require_once ROOT_PATH . '/routes/web.php';
    }
    
    /**
     * Executar aplicação
     */
    public function run()
    {
        $url = $_GET['url'] ?? '/';
        $this->router->dispatch($url);
    }
    
    /**
     * Obter configuração
     */
    public function getConfig($key = null, $default = null)
    {
        if ($key === null) {
            return $this->config;
        }
        
        $keys = explode('.', $key);
        $value = $this->config;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        
        return $value;
    }
    
    /**
     * Obter instância do banco de dados
     */
    public function getDb()
    {
        return $this->db;
    }
    
    /**
     * Obter roteador
     */
    public function getRouter()
    {
        return $this->router;
    }
}
