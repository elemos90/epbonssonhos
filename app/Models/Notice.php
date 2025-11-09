<?php

namespace App\Models;

use App\Core\Model;

class Notice extends Model
{
    protected $table = 'notices';
    
    /**
     * Buscar avisos publicados e não expirados
     */
    public function getPublished($filters = [])
    {
        $sql = "SELECT n.*, u.name as author_name 
                FROM {$this->table} n 
                LEFT JOIN users u ON n.created_by = u.id 
                WHERE n.status = 'published' 
                AND (n.expires_at IS NULL OR n.expires_at > NOW())";
        
        $params = [];
        
        // Filtros
        if (!empty($filters['type'])) {
            $sql .= " AND n.type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['level']) && $filters['level'] !== 'all') {
            $sql .= " AND (n.level = ? OR n.level = 'all' OR n.level IS NULL)";
            $params[] = $filters['level'];
        }
        
        if (!empty($filters['class']) && $filters['class'] !== 'all') {
            $sql .= " AND (n.class = ? OR n.class = 'all' OR n.class IS NULL)";
            $params[] = $filters['class'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (n.title LIKE ? OR n.summary LIKE ? OR n.body LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY n.created_at DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        return $this->query($sql, $params)->fetchAll();
    }
    
    /**
     * Buscar por status (para admin)
     */
    public function getByStatus($status)
    {
        $sql = "SELECT n.*, u.name as author_name 
                FROM {$this->table} n 
                LEFT JOIN users u ON n.created_by = u.id 
                WHERE n.status = ? 
                ORDER BY n.created_at DESC";
        
        return $this->query($sql, [$status])->fetchAll();
    }
    
    /**
     * Publicar aviso
     */
    public function publish($id)
    {
        return $this->update($id, [
            'status' => 'published',
            'published_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Ocultar avisos expirados
     */
    public function hideExpired()
    {
        $sql = "UPDATE {$this->table} 
                SET status = 'draft' 
                WHERE status = 'published' 
                AND expires_at IS NOT NULL 
                AND expires_at < NOW()";
        
        return $this->query($sql);
    }
}
