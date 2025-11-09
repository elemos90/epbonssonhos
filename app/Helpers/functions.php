<?php

/**
 * Funções auxiliares globais
 */

// Carregar helpers necessários
require_once __DIR__ . '/CSRF.php';
require_once __DIR__ . '/Security.php';

/**
 * Sanitizar string
 */
function sanitize($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

/**
 * Gerar token CSRF
 */
function csrf_token() {
    return \App\Helpers\CSRF::getToken();
}

/**
 * Gerar campo CSRF
 */
function csrf_field() {
    return \App\Helpers\CSRF::field();
}

/**
 * Gerar meta tag CSRF
 */
function csrf_meta() {
    return \App\Helpers\CSRF::metaTag();
}

/**
 * Validar token CSRF
 */
function csrf_validate() {
    return \App\Helpers\CSRF::validate();
}

/**
 * Escape HTML (anti-XSS)
 */
function e($string) {
    return \App\Helpers\Security::escapeHtml($string);
}

/**
 * Validar upload de imagem
 */
function validateImageUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'webp', 'avif'], $maxSize = 5242880) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erro no upload do arquivo';
        return $errors;
    }
    
    // Verificar tamanho
    if ($file['size'] > $maxSize) {
        $errors[] = 'Arquivo muito grande. Máximo: ' . ($maxSize / 1024 / 1024) . 'MB';
    }
    
    // Verificar tipo
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        $errors[] = 'Tipo de arquivo não permitido. Tipos aceitos: ' . implode(', ', $allowedTypes);
    }
    
    // Verificar se é imagem real
    $imageInfo = @getimagesize($file['tmp_name']);
    if (!$imageInfo) {
        $errors[] = 'O arquivo não é uma imagem válida';
    }
    
    return $errors;
}

/**
 * Validar upload de documento
 */
function validateDocumentUpload($file, $allowedTypes = ['pdf', 'doc', 'docx'], $maxSize = 5242880) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erro no upload do arquivo';
        return $errors;
    }
    
    // Verificar tamanho
    if ($file['size'] > $maxSize) {
        $errors[] = 'Arquivo muito grande. Máximo: ' . ($maxSize / 1024 / 1024) . 'MB';
    }
    
    // Verificar tipo
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        $errors[] = 'Tipo de arquivo não permitido. Tipos aceitos: ' . implode(', ', $allowedTypes);
    }
    
    return $errors;
}

/**
 * Salvar arquivo de upload
 */
function saveUploadedFile($file, $directory, $newName = null) {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileName = ($newName ?? uniqid()) . '.' . $ext;
    $destination = $directory . '/' . $fileName;
    
    // Criar diretório se não existir
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $fileName;
    }
    
    return false;
}

/**
 * Gerar slug
 */
function slug($string) {
    $string = mb_strtolower($string, 'UTF-8');
    
    // Caracteres portugueses
    $replacements = [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a',
        'é' => 'e', 'ê' => 'e',
        'í' => 'i',
        'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
        'ú' => 'u', 'ü' => 'u',
        'ç' => 'c'
    ];
    
    $string = strtr($string, $replacements);
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);
    $string = trim($string, '-');
    
    return $string;
}

/**
 * Truncar texto
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Formatar data para português
 */
function datePt($date, $format = 'long') {
    if (!$date) return '';
    
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    
    $months = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];
    
    $days = [
        0 => 'Domingo', 1 => 'Segunda-feira', 2 => 'Terça-feira',
        3 => 'Quarta-feira', 4 => 'Quinta-feira', 5 => 'Sexta-feira', 6 => 'Sábado'
    ];
    
    if ($format === 'long') {
        $day = date('j', $timestamp);
        $month = $months[(int)date('n', $timestamp)];
        $year = date('Y', $timestamp);
        return "{$day} de {$month} de {$year}";
    }
    
    if ($format === 'full') {
        $dayName = $days[(int)date('w', $timestamp)];
        $day = date('j', $timestamp);
        $month = $months[(int)date('n', $timestamp)];
        $year = date('Y', $timestamp);
        return "{$dayName}, {$day} de {$month} de {$year}";
    }
    
    return date('d/m/Y', $timestamp);
}

/**
 * Gerar URL de WhatsApp
 */
function whatsappUrl($number, $message = '') {
    $number = preg_replace('/[^0-9]/', '', $number);
    $message = urlencode($message);
    return "https://wa.me/{$number}?text={$message}";
}

/**
 * Mascarar apelido
 */
function maskLastName($fullName) {
    $parts = explode(' ', trim($fullName));
    if (count($parts) <= 1) {
        return $fullName;
    }
    
    $firstName = array_shift($parts);
    $lastNames = array_map(function($name) {
        return mb_substr($name, 0, 1) . str_repeat('*', mb_strlen($name) - 1);
    }, $parts);
    
    return $firstName . ' ' . implode(' ', $lastNames);
}

/**
 * Níveis educacionais
 */
function getEducationLevels() {
    return [
        'Pre' => 'Pré-Escolar',
        'EP1' => 'Ensino Primário 1º Grau (1ª-5ª classe)',
        'EP2' => 'Ensino Primário 2º Grau (6ª-7ª classe)',
        'ESG1' => 'Ensino Secundário Geral 1º Ciclo (8ª-10ª classe)',
        'ESG2' => 'Ensino Secundário Geral 2º Ciclo (11ª-12ª classe)'
    ];
}

/**
 * Feriados nacionais de Moçambique
 */
function getMozambiqueHolidays($year = null) {
    $year = $year ?? date('Y');
    
    return [
        "{$year}-01-01" => "Dia de Ano Novo",
        "{$year}-02-03" => "Dia dos Heróis Moçambicanos",
        "{$year}-04-07" => "Dia da Mulher Moçambicana",
        "{$year}-05-01" => "Dia Internacional dos Trabalhadores",
        "{$year}-06-25" => "Dia da Independência Nacional",
        "{$year}-09-07" => "Dia da Vitória",
        "{$year}-09-25" => "Dia das Forças Armadas de Libertação Nacional",
        "{$year}-10-04" => "Dia da Paz e Reconciliação",
        "{$year}-12-25" => "Dia da Família"
    ];
}

/**
 * Dias comemorativos educacionais
 */
function getEducationalDays($year = null) {
    $year = $year ?? date('Y');
    
    return [
        "{$year}-01-28" => "Dia Internacional da Proteção de Dados",
        "{$year}-02-11" => "Dia Internacional das Mulheres e Raparigas na Ciência",
        "{$year}-03-08" => "Dia Internacional da Mulher",
        "{$year}-03-21" => "Dia Internacional da Floresta e da Árvore",
        "{$year}-03-22" => "Dia Mundial da Água",
        "{$year}-04-22" => "Dia da Terra",
        "{$year}-04-23" => "Dia Mundial do Livro",
        "{$year}-05-05" => "Dia Mundial da Língua Portuguesa",
        "{$year}-06-05" => "Dia Mundial do Ambiente",
        "{$year}-06-16" => "Dia da Criança Africana",
        "{$year}-09-08" => "Dia Internacional da Alfabetização",
        "{$year}-10-05" => "Dia Mundial dos Professores",
        "{$year}-11-20" => "Dia Universal dos Direitos da Criança"
    ];
}

// Carregar IconHelper
require_once __DIR__ . '/IconHelper.php';

/**
 * Renderizar ícone Lucide (substitui emojis)
 * 
 * @param string $name Nome do ícone Lucide ou emoji
 * @param int $size Tamanho do ícone (padrão: 24)
 * @param string $class Classes CSS adicionais
 * @param array $attrs Atributos HTML adicionais
 * @return string HTML do ícone
 */
function icon($name, $size = 24, $class = '', $attrs = []) {
    return \App\Helpers\IconHelper::render($name, $size, $class, $attrs);
}

/**
 * Renderizar ícone inline (para uso em texto)
 * 
 * @param string $name Nome do ícone ou emoji
 * @param int $size Tamanho (padrão: 20)
 * @return string
 */
function icon_inline($name, $size = 20) {
    return \App\Helpers\IconHelper::inline($name, $size);
}

/**
 * Renderizar ícone de botão
 * 
 * @param string $name Nome do ícone ou emoji
 * @param int $size Tamanho (padrão: 18)
 * @return string
 */
function icon_button($name, $size = 18) {
    return \App\Helpers\IconHelper::button($name, $size);
}

/**
 * Renderizar ícone badge
 * 
 * @param string $name Nome do ícone ou emoji
 * @param int $size Tamanho (padrão: 32)
 * @param string $variant Variante (primary, success, warning, danger)
 * @return string
 */
function icon_badge($name, $size = 32, $variant = 'primary') {
    return \App\Helpers\IconHelper::badge($name, $size, $variant);
}
