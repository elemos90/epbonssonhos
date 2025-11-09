<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Event;
use App\Models\AuditLog;

class EventAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar eventos
     */
    public function index()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $eventModel = new Event();
        $events = $eventModel->all('starts_at DESC');
        
        return $this->view('admin.events.index', [
            'pageTitle' => 'Eventos',
            'events' => $events
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        return $this->view('admin.events.create', [
            'pageTitle' => 'Novo Evento'
        ]);
    }
    
    /**
     * Salvar novo evento
     */
    public function store()
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $eventModel = new Event();
        
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'] ?? null,
            'starts_at' => $_POST['starts_at'],
            'ends_at' => $_POST['ends_at'],
            'all_day' => isset($_POST['all_day']) ? 1 : 0,
            'location' => $_POST['location'] ?? null,
            'category' => $_POST['category'] ?? null,
            'status' => $_POST['status'] ?? 'published',
            'created_by' => $_SESSION['user_id']
        ];
        
        $id = $eventModel->insert($data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('created', 'events', $id, "Criou evento: {$_POST['title']}");
        
        $_SESSION['flash']['success'] = 'Evento criado com sucesso';
        return $this->redirect('/admin/eventos');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        
        $eventModel = new Event();
        $event = $eventModel->find($id);
        
        if (!$event) {
            $_SESSION['flash']['error'] = 'Evento não encontrado';
            return $this->redirect('/admin/eventos');
        }
        
        return $this->view('admin.events.edit', [
            'pageTitle' => 'Editar Evento',
            'event' => $event
        ]);
    }
    
    /**
     * Atualizar evento
     */
    public function update($id)
    {
        $this->requireRole(['direcao', 'coordenacao', 'secretaria']);
        $this->validateCsrf();
        
        $eventModel = new Event();
        $event = $eventModel->find($id);
        
        if (!$event) {
            $_SESSION['flash']['error'] = 'Evento não encontrado';
            return $this->redirect('/admin/eventos');
        }
        
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'] ?? null,
            'starts_at' => $_POST['starts_at'],
            'ends_at' => $_POST['ends_at'],
            'all_day' => isset($_POST['all_day']) ? 1 : 0,
            'location' => $_POST['location'] ?? null,
            'category' => $_POST['category'] ?? null,
            'status' => $_POST['status'] ?? 'published'
        ];
        
        $eventModel->update($id, $data);
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'events', $id, "Atualizou evento: {$_POST['title']}");
        
        $_SESSION['flash']['success'] = 'Evento atualizado com sucesso';
        return $this->redirect('/admin/eventos');
    }
    
    /**
     * Deletar evento
     */
    public function delete($id)
    {
        $this->requireRole(['direcao', 'coordenacao']);
        $this->validateCsrf();
        
        $eventModel = new Event();
        $event = $eventModel->find($id);
        
        if ($event) {
            $eventModel->delete($id);
            
            // Log
            $auditLog = new AuditLog();
            $auditLog->log('deleted', 'events', $id, "Deletou evento: {$event['title']}");
            
            $_SESSION['flash']['success'] = 'Evento deletado com sucesso';
        }
        
        return $this->redirect('/admin/eventos');
    }
    
    /**
     * Mostrar formulário de importação
     */
    public function showImport()
    {
        $this->requireRole(['direcao', 'coordenacao']);
        
        return $this->view('admin.events.import', [
            'pageTitle' => 'Importar Eventos'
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
        return $this->redirect('/admin/eventos');
    }
}
