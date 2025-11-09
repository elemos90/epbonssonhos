<?php

namespace App\Helpers;

/**
 * CSRF Protection Helper
 * Protege contra ataques Cross-Site Request Forgery
 */
class CSRF
{
    /**
     * Nome da sessão para token CSRF
     */
    private static $sessionKey = 'csrf_token';
    
    /**
     * Nome do campo no formulário
     */
    private static $fieldName = 'csrf_token';
    
    /**
     * Tempo de vida do token (em segundos)
     */
    private static $tokenLifetime = 3600; // 1 hora
    
    /**
     * Gera um novo token CSRF
     */
    public static function generateToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $timestamp = time();
        
        $_SESSION[self::$sessionKey] = [
            'token' => $token,
            'timestamp' => $timestamp
        ];
        
        return $token;
    }
    
    /**
     * Obtém o token atual (ou gera um novo se não existir)
     */
    public static function getToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Se não existe token ou expirou, gerar novo
        if (!isset($_SESSION[self::$sessionKey]) || self::isTokenExpired()) {
            return self::generateToken();
        }
        
        return $_SESSION[self::$sessionKey]['token'];
    }
    
    /**
     * Verifica se o token expirou
     */
    private static function isTokenExpired()
    {
        if (!isset($_SESSION[self::$sessionKey]['timestamp'])) {
            return true;
        }
        
        $elapsed = time() - $_SESSION[self::$sessionKey]['timestamp'];
        return $elapsed > self::$tokenLifetime;
    }
    
    /**
     * Valida o token CSRF
     */
    public static function validateToken($token)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Verificar se existe token na sessão
        if (!isset($_SESSION[self::$sessionKey])) {
            return false;
        }
        
        // Verificar se expirou
        if (self::isTokenExpired()) {
            return false;
        }
        
        // Comparação segura contra timing attacks
        return hash_equals($_SESSION[self::$sessionKey]['token'], $token);
    }
    
    /**
     * Valida o token do request atual
     */
    public static function validate()
    {
        $token = null;
        
        // Tentar obter token do POST
        if (isset($_POST[self::$fieldName])) {
            $token = $_POST[self::$fieldName];
        }
        // Tentar obter do header (para AJAX)
        elseif (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        
        if ($token === null) {
            return false;
        }
        
        return self::validateToken($token);
    }
    
    /**
     * Gera campo hidden HTML para formulário
     */
    public static function field()
    {
        $token = self::getToken();
        return sprintf(
            '<input type="hidden" name="%s" value="%s">',
            htmlspecialchars(self::$fieldName),
            htmlspecialchars($token)
        );
    }
    
    /**
     * Obtém meta tag para usar em AJAX
     */
    public static function metaTag()
    {
        $token = self::getToken();
        return sprintf(
            '<meta name="csrf-token" content="%s">',
            htmlspecialchars($token)
        );
    }
    
    /**
     * Middleware para validar CSRF em requests POST/PUT/DELETE
     */
    public static function middleware()
    {
        // Ignorar GET, HEAD, OPTIONS
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'])) {
            return true;
        }
        
        // Validar token
        if (!self::validate()) {
            http_response_code(403);
            die(json_encode([
                'error' => 'Token CSRF inválido ou expirado',
                'message' => 'Por favor, recarregue a página e tente novamente'
            ]));
        }
        
        return true;
    }
    
    /**
     * Regenera o token (usar após login/logout)
     */
    public static function regenerate()
    {
        return self::generateToken();
    }
    
    /**
     * Limpa o token da sessão
     */
    public static function clear()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION[self::$sessionKey]);
    }
}
