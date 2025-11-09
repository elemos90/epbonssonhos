<?php

namespace App\Helpers;

class IconGenerator
{
    private $sourceLogo;
    private $iconsDir;
    private $sizes = [72, 96, 128, 144, 152, 192, 384, 512];
    
    public function __construct($sourceLogo = null)
    {
        $basePath = dirname(dirname(__DIR__)) . '/public';
        $this->sourceLogo = $sourceLogo ?? $basePath . '/assets/images/logo.png';
        $this->iconsDir = $basePath . '/assets/images/icons';
    }
    
    /**
     * Gera todos os ícones PWA a partir do logo
     */
    public function generateAllIcons()
    {
        // Verificar se GD está instalado
        if (!extension_loaded('gd')) {
            throw new \Exception('Extensão GD não está instalada. Necessária para gerar ícones.');
        }
        
        // Verificar se o logo existe
        if (!file_exists($this->sourceLogo)) {
            throw new \Exception("Logo não encontrado: {$this->sourceLogo}");
        }
        
        // Criar pasta de ícones se não existir
        if (!is_dir($this->iconsDir)) {
            mkdir($this->iconsDir, 0755, true);
        }
        
        $results = [];
        $errors = [];
        
        foreach ($this->sizes as $size) {
            try {
                $this->generateIcon($size);
                $results[] = "icon-{$size}x{$size}.png";
            } catch (\Exception $e) {
                $errors[] = "Erro ao gerar {$size}x{$size}: " . $e->getMessage();
            }
        }
        
        return [
            'success' => count($results),
            'errors' => count($errors),
            'generated' => $results,
            'failed' => $errors
        ];
    }
    
    /**
     * Gera um ícone específico
     */
    private function generateIcon($size)
    {
        $outputPath = $this->iconsDir . "/icon-{$size}x{$size}.png";
        
        // Verificar se já existe e está atualizado
        if ($this->isIconUpToDate($outputPath)) {
            return true;
        }
        
        // Detectar tipo de imagem
        $imageInfo = getimagesize($this->sourceLogo);
        $mimeType = $imageInfo['mime'];
        
        // Criar imagem a partir do logo
        switch ($mimeType) {
            case 'image/png':
                $source = imagecreatefrompng($this->sourceLogo);
                break;
            case 'image/jpeg':
            case 'image/jpg':
                $source = imagecreatefromjpeg($this->sourceLogo);
                break;
            case 'image/gif':
                $source = imagecreatefromgif($this->sourceLogo);
                break;
            case 'image/webp':
                $source = imagecreatefromwebp($this->sourceLogo);
                break;
            default:
                throw new \Exception("Formato de imagem não suportado: {$mimeType}");
        }
        
        if (!$source) {
            throw new \Exception("Não foi possível criar imagem a partir do logo");
        }
        
        // Obter dimensões originais
        $originalWidth = imagesx($source);
        $originalHeight = imagesy($source);
        
        // Criar nova imagem com o tamanho desejado
        $icon = imagecreatetruecolor((int)$size, (int)$size);
        
        // Preservar transparência
        imagealphablending($icon, false);
        imagesavealpha($icon, true);
        $transparent = imagecolorallocatealpha($icon, 255, 255, 255, 127);
        imagefilledrectangle($icon, 0, 0, (int)$size, (int)$size, $transparent);
        imagealphablending($icon, true);
        
        // Calcular dimensões com padding (10%)
        $padding = (int)($size * 0.1);
        $targetSize = (int)($size - ($padding * 2));
        
        // Calcular posição para centralizar
        $x = $padding;
        $y = $padding;
        
        // Redimensionar e copiar
        imagecopyresampled(
            $icon, $source,
            (int)$x, (int)$y, 0, 0,
            $targetSize, $targetSize,
            (int)$originalWidth, (int)$originalHeight
        );
        
        // Salvar como PNG
        $saved = imagepng($icon, $outputPath, 9);
        
        // Limpar memória
        imagedestroy($source);
        imagedestroy($icon);
        
        if (!$saved) {
            throw new \Exception("Erro ao salvar ícone: {$outputPath}");
        }
        
        return true;
    }
    
    /**
     * Verifica se o ícone está atualizado
     */
    private function isIconUpToDate($iconPath)
    {
        if (!file_exists($iconPath)) {
            return false;
        }
        
        // Verificar se o logo foi modificado depois do ícone
        $logoTime = filemtime($this->sourceLogo);
        $iconTime = filemtime($iconPath);
        
        return $iconTime >= $logoTime;
    }
    
    /**
     * Verifica se todos os ícones existem
     */
    public function allIconsExist()
    {
        foreach ($this->sizes as $size) {
            $iconPath = $this->iconsDir . "/icon-{$size}x{$size}.png";
            if (!file_exists($iconPath)) {
                return false;
            }
        }
        return true;
    }
    
    /**
     * Gera ícones se necessário
     */
    public function generateIfNeeded()
    {
        if (!$this->allIconsExist()) {
            return $this->generateAllIcons();
        }
        
        return [
            'success' => count($this->sizes),
            'errors' => 0,
            'generated' => [],
            'message' => 'Todos os ícones já existem'
        ];
    }
    
    /**
     * Deleta todos os ícones gerados
     */
    public function deleteAllIcons()
    {
        $deleted = 0;
        
        foreach ($this->sizes as $size) {
            $iconPath = $this->iconsDir . "/icon-{$size}x{$size}.png";
            if (file_exists($iconPath)) {
                if (unlink($iconPath)) {
                    $deleted++;
                }
            }
        }
        
        return $deleted;
    }
    
    /**
     * Regenera todos os ícones (força recriação)
     */
    public function regenerateAllIcons()
    {
        $this->deleteAllIcons();
        return $this->generateAllIcons();
    }
}
