<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Teacher;
use App\Models\AuditLog;

class TeacherAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar docentes
     */
    public function index()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $teacherModel = new Teacher();
        $teachers = $teacherModel->all('order_position ASC, name ASC');
        
        return $this->view('admin.teachers.index', [
            'pageTitle' => 'Docentes',
            'teachers' => $teachers
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        $this->requireRole(['direcao', 'coordenacao']);
        
        return $this->view('admin.teachers.create', [
            'pageTitle' => 'Novo Docente'
        ]);
    }
    
    /**
     * Salvar novo docente
     */
    public function store()
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        $teacherModel = new Teacher();
        
        // Processar disciplinas: se vier como string separada por vírgula, converter para array
        $subjects = [];
        if (isset($_POST['subjects']) && !empty($_POST['subjects'])) {
            if (is_string($_POST['subjects'])) {
                $subjects = array_map('trim', explode(',', $_POST['subjects']));
                $subjects = array_filter($subjects); // Remove valores vazios
            } else {
                $subjects = $_POST['subjects'];
            }
        }
        
        $data = [
            'name' => $_POST['name'],
            'role' => $_POST['role'],
            'subjects_json' => json_encode($subjects),
            'degree' => $_POST['degree'] ?? null,
            'bio' => $_POST['bio'] ?? null,
            'office_hours' => $_POST['office_hours'] ?? null,
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'order_position' => $_POST['order_position'] ?? 0,
            'status' => $_POST['status'] ?? 'active',
            'created_by' => $_SESSION['user_id']
        ];
        
        $id = $teacherModel->insert($data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('created', 'teachers', $id, "Criou docente: {$_POST['name']}");
        
        $_SESSION['flash']['success'] = 'Docente criado com sucesso';
        return $this->redirect('/admin/docentes');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $this->requireRole(['direcao', 'coordenacao']);
        
        $teacherModel = new Teacher();
        $teacher = $teacherModel->find($id);
        
        if (!$teacher) {
            $_SESSION['flash']['error'] = 'Docente não encontrado';
            return $this->redirect('/admin/docentes');
        }
        
        return $this->view('admin.teachers.edit', [
            'pageTitle' => 'Editar Docente',
            'teacher' => $teacher
        ]);
    }
    
    /**
     * Atualizar docente
     */
    public function update($id)
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        $teacherModel = new Teacher();
        $teacher = $teacherModel->find($id);
        
        if (!$teacher) {
            $_SESSION['flash']['error'] = 'Docente não encontrado';
            return $this->redirect('/admin/docentes');
        }
        
        // Processar disciplinas: se vier como string separada por vírgula, converter para array
        $subjects = [];
        if (isset($_POST['subjects']) && !empty($_POST['subjects'])) {
            if (is_string($_POST['subjects'])) {
                $subjects = array_map('trim', explode(',', $_POST['subjects']));
                $subjects = array_filter($subjects); // Remove valores vazios
            } else {
                $subjects = $_POST['subjects'];
            }
        }
        
        $data = [
            'name' => $_POST['name'],
            'role' => $_POST['role'],
            'subjects_json' => json_encode($subjects),
            'degree' => $_POST['degree'] ?? null,
            'bio' => $_POST['bio'] ?? null,
            'office_hours' => $_POST['office_hours'] ?? null,
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'order_position' => $_POST['order_position'] ?? 0,
            'status' => $_POST['status'] ?? 'active'
        ];
        
        $teacherModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'teachers', $id, "Atualizou docente: {$_POST['name']}");
        
        $_SESSION['flash']['success'] = 'Docente atualizado com sucesso';
        return $this->redirect('/admin/docentes');
    }
    
    /**
     * Deletar docente
     */
    public function delete($id)
    {
        $this->requireRole(['direcao']);
        $this->validateCsrf();
        
        $teacherModel = new Teacher();
        $teacher = $teacherModel->find($id);
        
        if ($teacher) {
            $teacherModel->delete($id);
            
            // Log
            $auditLog = new AuditLog();
            $auditLog->log('deleted', 'teachers', $id, "Deletou docente: {$teacher['name']}");
            
            $_SESSION['flash']['success'] = 'Docente deletado com sucesso';
        }
        
        return $this->redirect('/admin/docentes');
    }
}
