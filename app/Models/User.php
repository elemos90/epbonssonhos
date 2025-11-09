<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected $table = 'users';
    
    /**
     * Criar novo utilizador
     */
    public function create($data)
    {
        // Hash da senha
        $data['password_hash'] = password_hash($data['password'], PASSWORD_ARGON2ID);
        unset($data['password']);
        
        return $this->insert($data);
    }
    
    /**
     * Verificar credenciais
     */
    public function verifyCredentials($email, $password)
    {
        $user = $this->findWhere(['email' => $email, 'status' => 'active']);
        
        if (!$user) {
            return false;
        }
        
        if (password_verify($password, $user['password_hash'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Atualizar último login
     */
    public function updateLastLogin($userId)
    {
        $sql = "UPDATE {$this->table} SET last_login = NOW() WHERE id = ?";
        return $this->query($sql, [$userId]);
    }
    
    /**
     * Atualizar senha
     */
    public function updatePassword($userId, $newPassword)
    {
        $passwordHash = password_hash($newPassword, PASSWORD_ARGON2ID);
        return $this->update($userId, [
            'password_hash' => $passwordHash,
            'force_password_change' => 0
        ]);
    }
    
    /**
     * Buscar por role
     */
    public function findByRole($role)
    {
        return $this->where(['role' => $role, 'status' => 'active'], 'name ASC');
    }
}
