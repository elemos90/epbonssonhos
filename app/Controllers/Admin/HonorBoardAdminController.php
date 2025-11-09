<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\HonorBoard;
use App\Models\AuditLog;

class HonorBoardAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar quadro de honra
     */
    public function index()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $honorModel = new HonorBoard();
        $honors = $honorModel->all('year DESC, period DESC');
        
        return $this->view('admin.honor.index', [
            'pageTitle' => 'Quadro de Honra',
            'honors' => $honors
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        return $this->view('admin.honor.create', [
            'pageTitle' => 'Adicionar ao Quadro de Honra'
        ]);
    }
    
    /**
     * Salvar
     */
    public function store()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $honorModel = new HonorBoard();
        
        $data = [
            'student_name' => $_POST['student_name'],
            'mask_lastname' => isset($_POST['mask_lastname']) ? 1 : 0,
            'level' => $_POST['level'],
            'class' => $_POST['class'],
            'group_code' => $_POST['group_code'] ?? null,
            'period' => $_POST['period'],
            'year' => $_POST['year'],
            'distinction' => $_POST['distinction'],
            'average' => $_POST['average'] ?? null,
            'notes' => $_POST['notes'] ?? null,
            'consent' => isset($_POST['consent']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'draft',
            'created_by' => $_SESSION['user_id']
        ];
        
        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $id = $honorModel->insert($data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('created', 'honor_board', $id, "Adicionou ao quadro: {$_POST['student_name']}");
        
        $_SESSION['flash']['success'] = 'Aluno adicionado ao quadro de honra';
        return $this->redirect('/admin/quadro-honra');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $honorModel = new HonorBoard();
        $honor = $honorModel->find($id);
        
        if (!$honor) {
            $_SESSION['flash']['error'] = 'Registro não encontrado';
            return $this->redirect('/admin/quadro-honra');
        }
        
        return $this->view('admin.honor.edit', [
            'pageTitle' => 'Editar Quadro de Honra',
            'honor' => $honor
        ]);
    }
    
    /**
     * Atualizar
     */
    public function update($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $honorModel = new HonorBoard();
        $honor = $honorModel->find($id);
        
        if (!$honor) {
            $_SESSION['flash']['error'] = 'Registro não encontrado';
            return $this->redirect('/admin/quadro-honra');
        }
        
        $data = [
            'student_name' => $_POST['student_name'],
            'mask_lastname' => isset($_POST['mask_lastname']) ? 1 : 0,
            'level' => $_POST['level'],
            'class' => $_POST['class'],
            'group_code' => $_POST['group_code'] ?? null,
            'period' => $_POST['period'],
            'year' => $_POST['year'],
            'distinction' => $_POST['distinction'],
            'average' => $_POST['average'] ?? null,
            'notes' => $_POST['notes'] ?? null,
            'consent' => isset($_POST['consent']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'draft'
        ];
        
        if ($data['status'] === 'published' && !$honor['published_at']) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $honorModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'honor_board', $id, "Atualizou quadro: {$_POST['student_name']}");
        
        $_SESSION['flash']['success'] = 'Registro atualizado com sucesso';
        return $this->redirect('/admin/quadro-honra');
    }
    
    /**
     * Deletar
     */
    public function delete($id)
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        $honorModel = new HonorBoard();
        $honor = $honorModel->find($id);
        
        if ($honor) {
            $honorModel->delete($id);
            
            // Log
            $auditLog = new AuditLog();
            $auditLog->log('deleted', 'honor_board', $id, "Deletou quadro: {$honor['student_name']}");
            
            $_SESSION['flash']['success'] = 'Registro deletado com sucesso';
        }
        
        return $this->redirect('/admin/quadro-honra');
    }
    
    /**
     * Mostrar formulário de importação
     */
    public function showImport()
    {
        $this->requireRole(['direcao', 'coordenacao']);
        
        return $this->view('admin.honor.import', [
            'pageTitle' => 'Importar Quadro de Honra'
        ]);
    }
    
    /**
     * Processar importação
     */
    public function import()
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        // TODO: Implementar lógica de importação
        
        $_SESSION['flash']['success'] = 'Importação em desenvolvimento';
        return $this->redirect('/admin/quadro-honra');
    }
}
