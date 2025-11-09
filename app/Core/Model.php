<?php

namespace App\Core;

/**
 * Modelo Base
 */
class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    /**
     * Buscar todos os registros
     */
    public function all($orderBy = null)
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->db->query($sql)->fetchAll();
    }
    
    /**
     * Buscar por ID
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE `{$this->primaryKey}` = ? LIMIT 1";
        return $this->db->query($sql, [$id])->fetch();
    }
    
    /**
     * Buscar por condição
     */
    public function where($conditions, $orderBy = null, $limit = null)
    {
        $where = [];
        $params = [];
        
        foreach ($conditions as $key => $value) {
            $where[] = "`{$key}` = ?";
            $params[] = $value;
        }
        
        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $where);
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->query($sql, $params)->fetchAll();
    }
    
    /**
     * Buscar um registro por condição
     */
    public function findWhere($conditions)
    {
        $where = [];
        $params = [];
        
        foreach ($conditions as $key => $value) {
            $where[] = "`{$key}` = ?";
            $params[] = $value;
        }
        
        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $where) . " LIMIT 1";
        return $this->db->query($sql, $params)->fetch();
    }
    
    /**
     * Inserir registro
     */
    public function insert($data)
    {
        $fields = array_keys($data);
        $escapedFields = array_map(function($field) {
            return "`{$field}`";
        }, $fields);
        $placeholders = array_fill(0, count($fields), '?');
        
        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(', ', $escapedFields),
            implode(', ', $placeholders)
        );
        
        $this->db->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }
    
    /**
     * Atualizar registro
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "`{$key}` = ?";
            $params[] = $value;
        }
        
        $params[] = $id;
        
        $sql = sprintf(
            "UPDATE %s SET %s WHERE `%s` = ?",
            $this->table,
            implode(', ', $fields),
            $this->primaryKey
        );
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Deletar registro
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE `{$this->primaryKey}` = ?";
        return $this->db->query($sql, [$id]);
    }
    
    /**
     * Contar registros
     */
    public function count($conditions = [])
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "`{$key}` = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $result = $this->db->query($sql, $params)->fetch();
        return (int)$result['total'];
    }
    
    /**
     * Executar query personalizada
     */
    public function query($sql, $params = [])
    {
        return $this->db->query($sql, $params);
    }
}
