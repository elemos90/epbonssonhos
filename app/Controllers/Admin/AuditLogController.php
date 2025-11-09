<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar logs de auditoria
     */
    public function index()
    {
        $this->requireRole(['direcao']);
        
        $auditModel = new AuditLog();
        
        // Filtros
        $action = $_GET['action'] ?? null;
        $userId = $_GET['user_id'] ?? null;
        $table = $_GET['table'] ?? null;
        
        $logs = $auditModel->getRecent(100, $action, $userId, $table);
        
        return $this->view('admin.logs.index', [
            'pageTitle' => 'Logs de Auditoria',
            'logs' => $logs,
            'filters' => [
                'action' => $action,
                'user_id' => $userId,
                'table' => $table
            ]
        ]);
    }
}
