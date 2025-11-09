<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Admission;
use App\Models\AuditLog;

class AdmissionAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar pedidos de admissão
     */
    public function index()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $admissionModel = new Admission();
        $admissions = $admissionModel->all('created_at DESC');
        
        return $this->view('admin.admissions.index', [
            'pageTitle' => 'Pedidos de Admissão',
            'admissions' => $admissions
        ]);
    }
    
    /**
     * Ver detalhes
     */
    public function show($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $admissionModel = new Admission();
        $admission = $admissionModel->find($id);
        
        if (!$admission) {
            $_SESSION['flash']['error'] = 'Pedido não encontrado';
            return $this->redirect('/admin/admissoes');
        }
        
        return $this->view('admin.admissions.show', [
            'pageTitle' => 'Detalhes do Pedido',
            'admission' => $admission
        ]);
    }
    
    /**
     * Atualizar status
     */
    public function updateStatus($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $admissionModel = new Admission();
        $admission = $admissionModel->find($id);
        
        if (!$admission) {
            $_SESSION['flash']['error'] = 'Pedido não encontrado';
            return $this->redirect('/admin/admissoes');
        }
        
        $data = [
            'status' => $_POST['status'],
            'notes' => $_POST['notes'] ?? $admission['notes']
        ];
        
        $admissionModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'admissions', $id, "Atualizou status para: {$_POST['status']}");
        
        $_SESSION['flash']['success'] = 'Status atualizado com sucesso';
        return $this->redirect("/admin/admissoes/{$id}");
    }
}
