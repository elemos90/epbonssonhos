<?php

namespace App\Models;

use App\Core\Model;

class Teacher extends Model
{
    protected $table = 'teachers';
    
    /**
     * Buscar docentes ativos
     */
    public function getActive($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active'";
        $params = [];
        
        if (!empty($filters['role'])) {
            $sql .= " AND role = ?";
            $params[] = $filters['role'];
        }
        
        $sql .= " ORDER BY order_position ASC, name ASC";
        
        return $this->query($sql, $params)->fetchAll();
    }
    
    /**
     * Buscar por disciplina
     */
    public function findBySubject($subject)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'active' 
                AND subjects_json LIKE ? 
                ORDER BY name ASC";
        
        return $this->query($sql, ['%' . $subject . '%'])->fetchAll();
    }
    
    /**
     * Buscar direção
     */
    public function getDirectors()
    {
        return $this->getActive(['role' => 'direcao']);
    }
    
    /**
     * Buscar coordenação
     */
    public function getCoordinators()
    {
        return $this->getActive(['role' => 'coordenacao']);
    }
}
