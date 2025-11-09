<?php

namespace App\Models;

use App\Core\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    
    /**
     * Registar ação
     */
    public function log($action, $tableName, $recordId = null, $description = null)
    {
        $data = [
            'user_id' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ];
        
        return $this->insert($data);
    }
    
    /**
     * Obter logs recentes
     */
    public function getRecent($limit = 50)
    {
        $sql = "SELECT l.*, u.name as user_name, u.email as user_email 
                FROM {$this->table} l 
                LEFT JOIN users u ON l.user_id = u.id 
                ORDER BY l.created_at DESC 
                LIMIT ?";
        
        return $this->query($sql, [$limit])->fetchAll();
    }
    
    /**
     * Obter logs por utilizador
     */
    public function getByUser($userId, $limit = 50)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        
        return $this->query($sql, [$userId, $limit])->fetchAll();
    }
}
