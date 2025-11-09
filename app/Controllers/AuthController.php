<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\AuditLog;

class AuthController extends Controller
{
    /**
     * Mostrar formulário de login
     */
    public function showLogin()
    {
        // Se já estiver autenticado, redirecionar
        if (isset($_SESSION['user_id'])) {
            return $this->redirect('/admin/dashboard');
        }
        
        return $this->view('auth.login', [
            'pageTitle' => 'Login'
        ]);
    }
    
    /**
     * Processar login
     */
    public function login()
    {
        $this->validateCsrf();
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $userModel = new User();
        $user = $userModel->verifyCredentials($email, $password);
        
        if (!$user) {
            $_SESSION['flash']['error'] = 'Credenciais inválidas';
            return $this->redirect('/admin/login');
        }
        
        // Criar sessão
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['force_password_change'] = $user['force_password_change'];
        
        // Atualizar último login
        $userModel->updateLastLogin($user['id']);
        
        // Log de auditoria
        $auditLog = new AuditLog();
        $auditLog->log('login', 'users', $user['id'], "Login bem-sucedido");
        
        // Se precisa trocar senha, redirecionar
        if ($user['force_password_change']) {
            return $this->redirect('/admin/alterar-senha');
        }
        
        return $this->redirect('/admin/dashboard');
    }
    
    /**
     * Logout
     */
    public function logout()
    {
        // Log de auditoria
        if (isset($_SESSION['user_id'])) {
            $auditLog = new AuditLog();
            $auditLog->log('logout', 'users', $_SESSION['user_id'], "Logout");
        }
        
        session_destroy();
        return $this->redirect('/admin/login');
    }
    
    /**
     * Mostrar formulário de alteração de senha
     */
    public function showChangePassword()
    {
        $this->requireAuth();
        
        return $this->view('auth.change-password', [
            'pageTitle' => 'Alterar Senha',
            'forceChange' => $_SESSION['force_password_change'] ?? false
        ]);
    }
    
    /**
     * Processar alteração de senha
     */
    public function changePassword()
    {
        $this->requireAuth();
        $this->validateCsrf();
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validar
        $errors = [];
        
        if (empty($currentPassword)) {
            $errors['current_password'][] = 'Senha atual é obrigatória';
        }
        
        if (strlen($newPassword) < 8) {
            $errors['new_password'][] = 'A nova senha deve ter no mínimo 8 caracteres';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'][] = 'As senhas não coincidem';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            return $this->redirect('/admin/alterar-senha');
        }
        
        // Verificar senha atual
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        
        if (!password_verify($currentPassword, $user['password_hash'])) {
            $_SESSION['flash']['error'] = 'Senha atual incorreta';
            return $this->redirect('/admin/alterar-senha');
        }
        
        // Atualizar senha
        $userModel->updatePassword($_SESSION['user_id'], $newPassword);
        $_SESSION['force_password_change'] = 0;
        
        // Log de auditoria
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'users', $_SESSION['user_id'], "Senha alterada");
        
        $_SESSION['flash']['success'] = 'Senha alterada com sucesso';
        return $this->redirect('/admin/dashboard');
    }
}
