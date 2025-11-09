<?php

namespace App\Models;

use App\Core\Model;

class Event extends Model
{
    protected $table = 'events';
    
    /**
     * Buscar eventos publicados
     */
    public function getPublished($year = null, $month = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published'";
        $params = [];
        
        if ($year) {
            $sql .= " AND YEAR(starts_at) = ?";
            $params[] = $year;
        }
        
        if ($month) {
            $sql .= " AND MONTH(starts_at) = ?";
            $params[] = $month;
        }
        
        $sql .= " ORDER BY starts_at ASC";
        
        return $this->query($sql, $params)->fetchAll();
    }
    
    /**
     * Buscar eventos próximos
     */
    public function getUpcoming($limit = 5)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'published' 
                AND starts_at >= NOW() 
                ORDER BY starts_at ASC 
                LIMIT ?";
        
        return $this->query($sql, [$limit])->fetchAll();
    }
    
    /**
     * Buscar eventos por categoria
     */
    public function getByCategory($category)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'published' 
                AND category = ? 
                ORDER BY starts_at ASC";
        
        return $this->query($sql, [$category])->fetchAll();
    }
    
    /**
     * Gerar URL de subscrição iCal
     */
    public function generateIcalUrl($eventId)
    {
        global $config;
        $baseUrl = rtrim($config['app_url'], '/');
        return "{$baseUrl}/calendario/ical/{$eventId}";
    }
}
