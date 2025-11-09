<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Notice;
use App\Models\Event;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\HonorBoard;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Dashboard principal
     */
    public function index()
    {
        // Forçar troca de senha se necessário
        if ($_SESSION['force_password_change']) {
            return $this->redirect('/admin/alterar-senha');
        }
        
        $noticeModel = new Notice();
        $eventModel = new Event();
        $userModel = new User();
        $auditModel = new AuditLog();
        $honorBoardModel = new HonorBoard();
        $teacherModel = new Teacher();
        
        // Contar avisos publicados
        $allNotices = $noticeModel->all();
        $publishedNotices = array_filter($allNotices, function($notice) {
            return $notice['status'] === 'published';
        });
        $totalNotices = count($publishedNotices);
        
        // Próximos eventos (eventos futuros publicados)
        $allEvents = $eventModel->all();
        $upcomingEvents = array_filter($allEvents, function($event) {
            return $event['status'] === 'published' && strtotime($event['starts_at']) > time();
        });
        
        // Contar alunos no quadro de honra (publicados)
        $allHonorStudents = $honorBoardModel->all();
        $publishedHonorStudents = array_filter($allHonorStudents, function($student) {
            return $student['status'] === 'published';
        });
        $totalHonorStudents = count($publishedHonorStudents);
        
        // Contar docentes ativos
        // Nota: teachers usa status 'active', não 'published'
        $allTeachers = $teacherModel->all();
        $activeTeachers = array_filter($allTeachers, function($teacher) {
            return $teacher['status'] === 'active';
        });
        $totalActiveTeachers = count($activeTeachers);
        
        // Estatísticas
        $stats = [
            'total_notices' => $totalNotices,
            'upcoming_events' => count($upcomingEvents),
            'honor_students' => $totalHonorStudents,
            'active_teachers' => $totalActiveTeachers
        ];
        
        // Avisos recentes (apenas publicados, mais recentes primeiro)
        $recentNotices = array_filter($allNotices, function($notice) {
            return $notice['status'] === 'published';
        });
        // Ordenar por data de criação (mais recente primeiro)
        usort($recentNotices, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        $recentNotices = array_slice($recentNotices, 0, 5);
        
        // Próximos eventos (limitar a 5)
        $upcomingEventsLimited = array_values($upcomingEvents);
        usort($upcomingEventsLimited, function($a, $b) {
            return strtotime($a['starts_at']) - strtotime($b['starts_at']);
        });
        $upcomingEventsLimited = array_slice($upcomingEventsLimited, 0, 5);
        
        // Logs recentes
        $recentLogs = $auditModel->getRecent(10);
        
        return $this->view('admin.dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'recentNotices' => $recentNotices,
            'upcomingEvents' => $upcomingEventsLimited,
            'recentLogs' => $recentLogs
        ]);
    }
}
