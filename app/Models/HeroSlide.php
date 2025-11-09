<?php

namespace App\Models;

use App\Core\Model;

class HeroSlide extends Model
{
    protected $table = 'hero_slides';
    
    /**
     * Buscar slides ativos ordenados
     */
    public function getActive()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'active' 
                ORDER BY order_position ASC, id ASC";
        
        return $this->query($sql)->fetchAll();
    }
    
    /**
     * Atualizar ordem dos slides
     */
    public function updateOrder($slideId, $newPosition)
    {
        $sql = "UPDATE {$this->table} 
                SET order_position = ? 
                WHERE id = ?";
        
        return $this->query($sql, [$newPosition, $slideId]);
    }
    
    /**
     * Buscar próxima posição
     */
    public function getNextPosition()
    {
        $sql = "SELECT COALESCE(MAX(order_position), 0) + 1 as next_position 
                FROM {$this->table}";
        
        $result = $this->query($sql)->fetch();
        return $result['next_position'] ?? 1;
    }
    
    /**
     * Upload de imagem
     */
    public function uploadImage($file, $type = 'background')
    {
        if (empty($file['name'])) {
            return null;
        }
        
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new \Exception('Tipo de arquivo não permitido. Use JPG, PNG, WEBP ou GIF.');
        }
        
        $maxSize = 10 * 1024 * 1024; // 10MB (para suportar GIFs animados)
        if ($file['size'] > $maxSize) {
            throw new \Exception('Arquivo muito grande. Tamanho máximo: 10MB.');
        }
        
        $uploadDir = ROOT_PATH . '/public/uploads/hero/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $type . '_' . uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Erro ao fazer upload do arquivo.');
        }
        
        return 'uploads/hero/' . $filename;
    }
    
    /**
     * Deletar imagem
     */
    public function deleteImage($imagePath)
    {
        if (empty($imagePath)) {
            return true;
        }
        
        $fullPath = ROOT_PATH . '/public/' . $imagePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return true;
    }
}
