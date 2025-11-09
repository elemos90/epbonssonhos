<?php

namespace App\Models;

use App\Core\Model;

class HonorBoard extends Model
{
    protected $table = 'honor_board';
    
    /**
     * Buscar registos publicados com filtros
     */
    public function getPublished($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published'";
        $params = [];
        
        if (!empty($filters['level'])) {
            $sql .= " AND level = ?";
            $params[] = $filters['level'];
        }
        
        if (!empty($filters['class'])) {
            $sql .= " AND class = ?";
            $params[] = $filters['class'];
        }
        
        if (!empty($filters['period'])) {
            $sql .= " AND period = ?";
            $params[] = $filters['period'];
        }
        
        if (!empty($filters['year'])) {
            $sql .= " AND year = ?";
            $params[] = $filters['year'];
        } else {
            // Ano corrente por padrão
            $sql .= " AND year = ?";
            $params[] = date('Y');
        }
        
        if (!empty($filters['distinction'])) {
            $sql .= " AND distinction = ?";
            $params[] = $filters['distinction'];
        }
        
        $sql .= " ORDER BY average DESC, student_name ASC";
        
        return $this->query($sql, $params)->fetchAll();
    }
    
    /**
     * Obter nome formatado (com ou sem máscara)
     */
    public function getDisplayName($record, $globalMask = false)
    {
        $shouldMask = $record['mask_lastname'] || $globalMask;
        
        if ($shouldMask) {
            return maskLastName($record['student_name']);
        }
        
        return $record['student_name'];
    }
    
    /**
     * Exportar para CSV
     */
    public function exportToCsv($filters = [])
    {
        $records = $this->getPublished($filters);
        
        $csv = "Nome,Nível,Classe,Turma,Período,Ano,Distinção,Média\n";
        
        foreach ($records as $record) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $record['student_name'],
                $record['level'],
                $record['class'],
                $record['group_code'] ?? '',
                $record['period'],
                $record['year'],
                $record['distinction'],
                $record['average'] ?? ''
            );
        }
        
        return $csv;
    }
}
