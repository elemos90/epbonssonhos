<?php

namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected $table = 'settings';
    
    /**
     * Obter configuração por chave
     */
    public function get($key, $default = null)
    {
        $setting = $this->findWhere(['key' => $key]);
        return $setting ? $setting['value'] : $default;
    }
    
    /**
     * Definir configuração
     */
    public function set($key, $value)
    {
        $existing = $this->findWhere(['key' => $key]);
        
        if ($existing) {
            return $this->update($existing['id'], ['value' => $value]);
        }
        
        return $this->insert(['key' => $key, 'value' => $value]);
    }
    
    /**
     * Obter todas as configurações como array
     */
    public function getAll()
    {
        $settings = $this->all();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting['key']] = $setting['value'];
        }
        
        return $result;
    }
}
