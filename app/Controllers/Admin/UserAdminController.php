<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\User;
use App\Models\AuditLog;

class UserAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(['direcao']);
    }
    
    /**
     * Listar utilizadores
     */
    public function index()
    {
        $userModel = new User();
        $users = $userModel->all('name ASC');
        
        return $this->view('admin.users.index', [
            'pageTitle' => 'Utilizadores',
            'users' => $users
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        return $this->view('admin.users.create', [
            'pageTitle' => 'Novo Utilizador'
        ]);
    }
    
    /**
     * Salvar utilizador
     */
    public function store()
    {
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/utilizadores/criar');
        }
        
        $userModel = new User();
        
        // Verificar se email já existe
        if ($userModel->findWhere(['email' => $_POST['email']])) {
            $_SESSION['flash']['error'] = 'Email já está em uso';
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/utilizadores/criar');
        }
        
        $id = $userModel->create([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'role' => $_POST['role'],
            'status' => $_POST['status'] ?? 'active',
            'force_password_change' => isset($_POST['force_password_change']) ? 1 : 0
        ]);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('created', 'users', $id, "Criou utilizador: {$_POST['name']}");
        
        $_SESSION['flash']['success'] = 'Utilizador criado com sucesso';
        return $this->redirect('/admin/utilizadores');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $userModel = new User();
        $user = $userModel->find($id);
        
        if (!$user) {
            $_SESSION['flash']['error'] = 'Utilizador não encontrado';
            return $this->redirect('/admin/utilizadores');
        }
        
        return $this->view('admin.users.edit', [
            'pageTitle' => 'Editar Utilizador',
            'user' => $user
        ]);
    }
    
    /**
     * Atualizar utilizador
     */
    public function update($id)
    {
        $this->validateCsrf();
        
        $userModel = new User();
        $user = $userModel->find($id);
        
        if (!$user) {
            $_SESSION['flash']['error'] = 'Utilizador não encontrado';
            return $this->redirect('/admin/utilizadores');
        }
        
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'role' => $_POST['role'],
            'status' => $_POST['status']
        ];
        
        // Se nova senha foi fornecida
        if (!empty($_POST['password'])) {
            $data['password_hash'] = password_hash($_POST['password'], PASSWORD_ARGON2ID);
            $data['force_password_change'] = isset($_POST['force_password_change']) ? 1 : 0;
        }
        
        $userModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'users', $id, "Atualizou utilizador: {$_POST['name']}");
        
        $_SESSION['flash']['success'] = 'Utilizador atualizado com sucesso';
        return $this->redirect('/admin/utilizadores');
    }
    
    /**
     * Deletar utilizador
     */
    public function delete($id)
    {
        $this->validateCsrf();
        
        // Não permitir deletar a si mesmo
        if ($id == $_SESSION['user_id']) {
            $_SESSION['flash']['error'] = 'Não pode deletar o seu próprio utilizador';
            return $this->redirect('/admin/utilizadores');
        }
        
        $userModel = new User();
        $user = $userModel->find($id);
        
        if ($user) {
            $userModel->delete($id);
            
            // Log
            $auditLog = new AuditLog();
            $auditLog->log('deleted', 'users', $id, "Deletou utilizador: {$user['name']}");
            
            $_SESSION['flash']['success'] = 'Utilizador deletado com sucesso';
        }
        
        return $this->redirect('/admin/utilizadores');
    }
}
