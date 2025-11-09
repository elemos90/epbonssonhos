<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Notice;
use App\Models\AuditLog;

class NoticeAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar avisos
     */
    public function index()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $noticeModel = new Notice();
        $notices = $noticeModel->all('created_at DESC');
        
        return $this->view('admin.notices.index', [
            'pageTitle' => 'Avisos e Circulares',
            'notices' => $notices
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        return $this->view('admin.notices.create', [
            'pageTitle' => 'Novo Aviso',
            'levels' => getEducationLevels()
        ]);
    }
    
    /**
     * Salvar novo aviso
     */
    public function store()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3',
            'type' => 'required',
            'status' => 'required'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/avisos/criar');
        }
        
        $noticeModel = new Notice();
        
        // Processar anexos se houver
        $attachments = [];
        if (!empty($_FILES['attachments']['name'][0])) {
            $attachments = $this->handleFileUploads($_FILES['attachments']);
        }
        
        $data = [
            'title' => $_POST['title'],
            'summary' => $_POST['summary'] ?? null,
            'body' => $_POST['body'] ?? null,
            'type' => $_POST['type'],
            'level' => $_POST['level'] ?? null,
            'class' => $_POST['class'] ?? null,
            'group_code' => $_POST['group_code'] ?? null,
            'unit' => $_POST['unit'] ?? null,
            'expires_at' => $_POST['expires_at'] ?? null,
            'attachments_json' => !empty($attachments) ? json_encode($attachments) : null,
            'status' => $_POST['status'],
            'created_by' => $_SESSION['user_id']
        ];
        
        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $id = $noticeModel->insert($data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('created', 'notices', $id, "Criou aviso: {$_POST['title']}");
        
        $_SESSION['flash']['success'] = 'Aviso criado com sucesso';
        return $this->redirect('/admin/avisos');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $noticeModel = new Notice();
        $notice = $noticeModel->find($id);
        
        if (!$notice) {
            $_SESSION['flash']['error'] = 'Aviso não encontrado';
            return $this->redirect('/admin/avisos');
        }
        
        return $this->view('admin.notices.edit', [
            'pageTitle' => 'Editar Aviso',
            'notice' => $notice,
            'levels' => getEducationLevels()
        ]);
    }
    
    /**
     * Atualizar aviso
     */
    public function update($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $noticeModel = new Notice();
        $notice = $noticeModel->find($id);
        
        if (!$notice) {
            $_SESSION['flash']['error'] = 'Aviso não encontrado';
            return $this->redirect('/admin/avisos');
        }
        
        $data = [
            'title' => $_POST['title'],
            'summary' => $_POST['summary'] ?? null,
            'body' => $_POST['body'] ?? null,
            'type' => $_POST['type'],
            'level' => $_POST['level'] ?? null,
            'class' => $_POST['class'] ?? null,
            'group_code' => $_POST['group_code'] ?? null,
            'unit' => $_POST['unit'] ?? null,
            'expires_at' => $_POST['expires_at'] ?? null,
            'status' => $_POST['status']
        ];
        
        if ($data['status'] === 'published' && !$notice['published_at']) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $noticeModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'notices', $id, "Atualizou aviso: {$_POST['title']}");
        
        $_SESSION['flash']['success'] = 'Aviso atualizado com sucesso';
        return $this->redirect('/admin/avisos');
    }
    
    /**
     * Deletar aviso
     */
    public function delete($id)
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        $noticeModel = new Notice();
        $notice = $noticeModel->find($id);
        
        if ($notice) {
            $noticeModel->delete($id);
            
            // Log
            $auditLog = new AuditLog();
            $auditLog->log('deleted', 'notices', $id, "Deletou aviso: {$notice['title']}");
            
            $_SESSION['flash']['success'] = 'Aviso deletado com sucesso';
        }
        
        return $this->redirect('/admin/avisos');
    }
    
    /**
     * Processar uploads de arquivos
     */
    protected function handleFileUploads($files)
    {
        $uploadedFiles = [];
        $uploadDir = STORAGE_PATH . '/uploads/notices';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $tmpName = $files['tmp_name'][$key];
                $fileName = uniqid() . '_' . basename($name);
                $filePath = $uploadDir . '/' . $fileName;
                
                if (move_uploaded_file($tmpName, $filePath)) {
                    $uploadedFiles[] = [
                        'name' => $name,
                        'path' => 'uploads/notices/' . $fileName,
                        'size' => $files['size'][$key]
                    ];
                }
            }
        }
        
        return $uploadedFiles;
    }
}
