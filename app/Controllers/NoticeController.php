<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notice;

class NoticeController extends Controller
{
    /**
     * Listar avisos (vitrine)
     */
    public function index()
    {
        $noticeModel = new Notice();
        
        // Ocultar avisos expirados
        $noticeModel->hideExpired();
        
        // Filtros
        $filters = [
            'type' => $_GET['type'] ?? null,
            'level' => $_GET['level'] ?? null,
            'class' => $_GET['class'] ?? null,
            'search' => $_GET['search'] ?? null
        ];
        
        $notices = $noticeModel->getPublished($filters);
        
        return $this->view('notices.index', [
            'pageTitle' => 'Avisos e Circulares',
            'notices' => $notices,
            'filters' => $filters,
            'levels' => getEducationLevels()
        ]);
    }
    
    /**
     * Ver detalhes do aviso
     */
    public function show($id)
    {
        $noticeModel = new Notice();
        $notice = $noticeModel->find($id);
        
        if (!$notice || $notice['status'] !== 'published') {
            http_response_code(404);
            return $this->view('errors.404', ['pageTitle' => 'Não encontrado']);
        }
        
        // Verificar se expirou
        if ($notice['expires_at'] && strtotime($notice['expires_at']) < time()) {
            http_response_code(404);
            return $this->view('errors.404', ['pageTitle' => 'Não encontrado']);
        }
        
        return $this->view('notices.show', [
            'pageTitle' => $notice['title'],
            'notice' => $notice
        ]);
    }
}
