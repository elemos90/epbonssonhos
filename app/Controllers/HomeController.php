<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notice;
use App\Models\Event;
use App\Models\HonorBoard;
use App\Models\Course;
use App\Models\Setting;
use App\Models\HeroSlide;

class HomeController extends Controller
{
    /**
     * Página inicial
     */
    public function index()
    {
        $noticeModel = new Notice();
        $eventModel = new Event();
        $courseModel = new Course();
        $settingModel = new Setting();
        $heroSlideModel = new HeroSlide();
        
        // Buscar slides do hero (ativos e ordenados)
        $heroSlides = $heroSlideModel->getActive();
        
        // Buscar avisos recentes
        $recentNotices = $noticeModel->getPublished(['limit' => 6]);
        
        // Buscar próximos eventos
        $upcomingEvents = $eventModel->getUpcoming(5);
        
        // Buscar cursos ativos
        $courses = $courseModel->getActive();
        
        // Configurações da escola
        $settings = $settingModel->getAll();
        
        return $this->view('home.index', [
            'pageTitle' => 'Início',
            'heroSlides' => $heroSlides,
            'recentNotices' => $recentNotices,
            'upcomingEvents' => $upcomingEvents,
            'courses' => $courses,
            'settings' => $settings
        ]);
    }
    
    /**
     * Página sobre
     */
    public function about()
    {
        $settingModel = new Setting();
        $settings = $settingModel->getAll();
        
        return $this->view('home.about', [
            'pageTitle' => 'Sobre Nós',
            'settings' => $settings
        ]);
    }
    
    /**
     * Contactos
     */
    public function contact()
    {
        $settingModel = new Setting();
        $settings = $settingModel->getAll();
        
        return $this->view('home.contact', [
            'pageTitle' => 'Contactos',
            'settings' => $settings
        ]);
    }
    
    /**
     * Processar formulário de contacto
     */
    public function submitContact()
    {
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required|min:10'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/contactos');
        }
        
        // Aqui você pode enviar e-mail ou salvar no banco
        // Por enquanto, apenas mensagem de sucesso
        
        $_SESSION['flash']['success'] = 'Mensagem enviada com sucesso! Entraremos em contacto em breve.';
        return $this->redirect('/contactos');
    }
}
