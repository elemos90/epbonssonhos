<?php
/**
 * Configurações da Aplicação
 */

// Carregar variáveis de ambiente
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

return [
    'app_name' => $_ENV['APP_NAME'] ?? 'Escola Privada Bons Sonhos',
    'app_url' => $_ENV['APP_URL'] ?? 'http://localhost',
    'app_env' => $_ENV['APP_ENV'] ?? 'development',
    
    'timezone' => 'Africa/Maputo',
    'locale' => 'pt_MZ',
    'charset' => 'UTF-8',
    
    // Sessão
    'session' => [
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 7200),
        'cookie_name' => 'epbs_session',
        'cookie_secure' => $_ENV['APP_ENV'] === 'production',
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ],
    
    // Segurança
    'security' => [
        'csrf_token_name' => $_ENV['CSRF_TOKEN_NAME'] ?? '_token',
        'hash_algo' => $_ENV['HASH_ALGO'] ?? 'argon2id',
        'password_min_length' => 8,
    ],
    
    // Upload
    'upload' => [
        'max_size' => (int)($_ENV['MAX_UPLOAD_SIZE'] ?? 5242880), // 5MB
        'allowed_images' => explode(',', $_ENV['ALLOWED_IMAGE_TYPES'] ?? 'jpg,jpeg,png,webp,avif'),
        'allowed_documents' => explode(',', $_ENV['ALLOWED_DOCUMENT_TYPES'] ?? 'pdf,doc,docx'),
        'storage_path' => STORAGE_PATH . '/uploads'
    ],
    
    // E-mail
    'mail' => [
        'driver' => 'smtp',
        'host' => $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com',
        'port' => (int)($_ENV['SMTP_PORT'] ?? 587),
        'username' => $_ENV['SMTP_USER'] ?? '',
        'password' => $_ENV['SMTP_PASS'] ?? '',
        'encryption' => 'tls',
        'from' => [
            'address' => $_ENV['SMTP_FROM_EMAIL'] ?? 'egaslemos@gmail.com',
            'name' => $_ENV['SMTP_FROM_NAME'] ?? 'Escola Privada Bons Sonhos'
        ]
    ],
    
    // Google Analytics
    'analytics' => [
        'ga4_id' => $_ENV['GA4_MEASUREMENT_ID'] ?? ''
    ],
    
    // WhatsApp
    'whatsapp' => [
        'number' => $_ENV['WHATSAPP_NUMBER'] ?? '+258879128683',
        'default_message' => 'Olá! Gostaria de saber mais informações sobre a Escola Privada Bons Sonhos.'
    ],
    
    // Escola (valores padrão - serão substituídos pelos da BD)
    'school' => [
        'name' => 'Escola Privada Bons Sonhos',
        'email' => 'egaslemos@gmail.com',
        'phone' => '+258 87 912 8683',
        'address' => 'Av. Mouzinho de Alburquerque, Bairro de Chaimite',
        'city' => 'Maputo',
        'country' => 'Moçambique',
        'nuit' => '',
        'primary_color' => '#2563eb',
        'secondary_color' => '#f59e0b',
        'mask_lastnames' => false
    ]
];
