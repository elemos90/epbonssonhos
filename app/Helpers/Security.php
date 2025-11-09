<?php

namespace App\Helpers;

/**
 * Security Helper
 * Funções para sanitização e validação de inputs
 */
class Security
{
    /**
     * Sanitiza string removendo tags HTML e caracteres especiais
     */
    public static function sanitizeString($string)
    {
        if ($string === null) {
            return '';
        }
        
        // Remover tags HTML
        $string = strip_tags($string);
        
        // Remover espaços extras
        $string = trim($string);
        
        // Remover caracteres especiais perigosos
        $string = preg_replace('/[<>]/', '', $string);
        
        return $string;
    }
    
    /**
     * Sanitiza email
     */
    public static function sanitizeEmail($email)
    {
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }
    
    /**
     * Sanitiza URL
     */
    public static function sanitizeUrl($url)
    {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
    
    /**
     * Sanitiza número inteiro
     */
    public static function sanitizeInt($number)
    {
        return filter_var($number, FILTER_SANITIZE_NUMBER_INT);
    }
    
    /**
     * Sanitiza número float
     */
    public static function sanitizeFloat($number)
    {
        return filter_var($number, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }
    
    /**
     * Escapa HTML (prevenir XSS)
     */
    public static function escapeHtml($string)
    {
        if ($string === null) {
            return '';
        }
        
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    
    /**
     * Escapa para uso em JavaScript
     */
    public static function escapeJs($string)
    {
        if ($string === null) {
            return '';
        }
        
        return json_encode($string, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
    
    /**
     * Valida email
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Valida URL
     */
    public static function validateUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    /**
     * Valida se é número inteiro
     */
    public static function validateInt($number)
    {
        return filter_var($number, FILTER_VALIDATE_INT) !== false;
    }
    
    /**
     * Valida se é número float
     */
    public static function validateFloat($number)
    {
        return filter_var($number, FILTER_VALIDATE_FLOAT) !== false;
    }
    
    /**
     * Valida senha forte
     * Mínimo 8 caracteres, 1 maiúscula, 1 minúscula, 1 número
     */
    public static function validatePassword($password)
    {
        if (strlen($password) < 8) {
            return false;
        }
        
        // Pelo menos uma letra maiúscula
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        
        // Pelo menos uma letra minúscula
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }
        
        // Pelo menos um número
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Hash seguro de senha
     */
    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verifica hash de senha
     */
    public static function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
    
    /**
     * Previne SQL Injection - Escapa string para SQL
     * NOTA: Use prepared statements sempre que possível!
     */
    public static function escapeSql($string, $connection = null)
    {
        if ($connection && method_exists($connection, 'real_escape_string')) {
            return $connection->real_escape_string($string);
        }
        
        // Fallback: escapar caracteres perigosos
        return addslashes($string);
    }
    
    /**
     * Limita tamanho de string
     */
    public static function limitString($string, $limit = 255)
    {
        if (strlen($string) > $limit) {
            return substr($string, 0, $limit);
        }
        return $string;
    }
    
    /**
     * Remove caracteres não alfanuméricos (exceto espaços)
     */
    public static function alphanumeric($string, $allowSpaces = true)
    {
        if ($allowSpaces) {
            return preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
        }
        return preg_replace('/[^a-zA-Z0-9]/', '', $string);
    }
    
    /**
     * Valida telefone (formato: +258 XX XXX XXXX ou variações)
     */
    public static function validatePhone($phone)
    {
        // Remove espaços e caracteres especiais
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        
        // Validar formato básico (8-15 dígitos)
        return preg_match('/^\+?[0-9]{8,15}$/', $phone);
    }
    
    /**
     * Sanitiza nome de arquivo
     */
    public static function sanitizeFilename($filename)
    {
        // Remove extensão
        $info = pathinfo($filename);
        $name = $info['filename'];
        $ext = isset($info['extension']) ? $info['extension'] : '';
        
        // Remove caracteres especiais
        $name = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
        
        // Remove underscores múltiplos
        $name = preg_replace('/_+/', '_', $name);
        
        // Reconstrói com extensão
        return $ext ? $name . '.' . $ext : $name;
    }
    
    /**
     * Valida extensão de arquivo
     */
    public static function validateFileExtension($filename, array $allowedExtensions)
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, array_map('strtolower', $allowedExtensions));
    }
    
    /**
     * Valida tamanho de arquivo
     */
    public static function validateFileSize($size, $maxSizeInMB = 2)
    {
        $maxBytes = $maxSizeInMB * 1024 * 1024;
        return $size <= $maxBytes;
    }
    
    /**
     * Gera token aleatório seguro
     */
    public static function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Valida data no formato Y-m-d
     */
    public static function validateDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    /**
     * Rate limiting simples baseado em IP
     */
    public static function rateLimit($key, $maxAttempts = 5, $decayMinutes = 15)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $sessionKey = 'rate_limit_' . $key;
        $now = time();
        
        // Inicializar se não existir
        if (!isset($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = [
                'attempts' => 0,
                'reset_at' => $now + ($decayMinutes * 60)
            ];
        }
        
        $data = $_SESSION[$sessionKey];
        
        // Reset se tempo expirou
        if ($now >= $data['reset_at']) {
            $_SESSION[$sessionKey] = [
                'attempts' => 1,
                'reset_at' => $now + ($decayMinutes * 60)
            ];
            return true;
        }
        
        // Verificar limite
        if ($data['attempts'] >= $maxAttempts) {
            $remainingTime = $data['reset_at'] - $now;
            throw new \Exception("Muitas tentativas. Tente novamente em " . ceil($remainingTime / 60) . " minutos.");
        }
        
        // Incrementar tentativas
        $_SESSION[$sessionKey]['attempts']++;
        return true;
    }
    
    /**
     * Detecta tentativas de path traversal
     */
    public static function validatePath($path)
    {
        // Detectar ../ ou ..\
        if (strpos($path, '..') !== false) {
            return false;
        }
        
        // Detectar null bytes
        if (strpos($path, "\0") !== false) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Limpa input recursivamente (arrays)
     */
    public static function cleanInput($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::cleanInput($value);
            }
            return $data;
        }
        
        return self::sanitizeString($data);
    }
}

// ============================================
// FUNÇÕES HELPER GLOBAIS
// ============================================

/**
 * Escapa HTML (alias para escapeHtml)
 */
function e($string) {
    return \App\Helpers\Security::escapeHtml($string);
}

/**
 * Sanitiza string
 */
function clean($string) {
    return \App\Helpers\Security::sanitizeString($string);
}

/**
 * Valida email
 */
function valid_email($email) {
    return \App\Helpers\Security::validateEmail($email);
}

/**
 * Hash de senha
 */
function hash_password($password) {
    return \App\Helpers\Security::hashPassword($password);
}

/**
 * Verifica senha
 */
function verify_password($password, $hash) {
    return \App\Helpers\Security::verifyPassword($password, $hash);
}
