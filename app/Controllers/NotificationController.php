<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notice;
use App\Models\Event;

class NotificationController extends Controller
{
    /**
     * API: Obter notificações recentes
     */
    public function getRecent()
    {
        $noticeModel = new Notice();
        $eventModel = new Event();
        
        // Buscar avisos recentes (últimos 5)
        $recentNotices = $noticeModel->getPublished(['limit' => 5]);
        
        // Buscar eventos próximos (próximos 3)
        $upcomingEvents = $eventModel->getUpcoming(3);
        
        $notifications = [];
        
        // Adicionar avisos
        foreach ($recentNotices as $notice) {
            $notifications[] = [
                'id' => 'notice-' . $notice['id'],
                'type' => 'notice',
                'title' => $notice['title'],
                'message' => substr($notice['summary'] ?? '', 0, 100),
                'link' => '/avisos/' . $notice['id'],
                'date' => $notice['published_at'] ?? $notice['created_at'],
                'read' => false
            ];
        }
        
        // Adicionar eventos
        foreach ($upcomingEvents as $event) {
            $notifications[] = [
                'id' => 'event-' . $event['id'],
                'type' => 'event',
                'title' => $event['title'],
                'message' => 'Evento em ' . date('d/m/Y', strtotime($event['starts_at'])),
                'link' => '/calendario',
                'date' => $event['starts_at'],
                'read' => false
            ];
        }
        
        // Ordenar por data
        usort($notifications, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        // Limitar a 10 notificações
        $notifications = array_slice($notifications, 0, 10);
        
        return $this->json([
            'notifications' => $notifications,
            'count' => count($notifications),
            'unread' => count(array_filter($notifications, fn($n) => !$n['read']))
        ]);
    }
    
    /**
     * API: Marcar notificação como lida
     */
    public function markAsRead()
    {
        // Implementar lógica para marcar como lida
        // Por enquanto apenas retornar sucesso
        return $this->json(['success' => true]);
    }
    
    /**
     * API: Obter contagem de notificações não lidas
     */
    public function getUnreadCount()
    {
        // Por enquanto retornar 0
        // Futuramente buscar do BD
        $count = 0;
        
        return $this->json(['count' => $count]);
    }
}
