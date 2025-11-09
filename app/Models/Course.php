<?php

namespace App\Models;

use App\Core\Model;

class Course extends Model
{
    protected $table = 'courses';
    
    /**
     * Buscar cursos ativos
     */
    public function getActive()
    {
        return $this->where(['status' => 'active'], 'order_position ASC');
    }
    
    /**
     * Buscar por nível
     */
    public function getByLevel($level)
    {
        return $this->findWhere(['level' => $level, 'status' => 'active']);
    }
}
