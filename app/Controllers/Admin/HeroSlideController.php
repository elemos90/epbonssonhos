<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\HeroSlide;
use App\Models\AuditLog;

class HeroSlideController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }
    
    /**
     * Listar slides
     */
    public function index()
    {
        $heroSlideModel = new HeroSlide();
        $slides = $heroSlideModel->all('order_position ASC, id ASC');
        
        return $this->view('admin.hero.index', [
            'pageTitle' => 'Hero Slider',
            'slides' => $slides
        ]);
    }
    
    /**
     * Formulário de criação
     */
    public function create()
    {
        return $this->view('admin.hero.create', [
            'pageTitle' => 'Novo Slide'
        ]);
    }
    
    /**
     * Salvar novo slide
     */
    public function store()
    {
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3',
            'subtitle' => 'required|min:10',
            'button_1_text' => 'required',
            'button_1_url' => 'required',
            'status' => 'required|in:active,inactive'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/hero-slider/criar');
        }
        
        $heroSlideModel = new HeroSlide();
        
        // Upload de imagens
        $backgroundImage = null;
        $sideImage = null;
        
        try {
            if (!empty($_FILES['background_image']['name'])) {
                $backgroundImage = $heroSlideModel->uploadImage($_FILES['background_image'], 'background');
            }
            
            if (!empty($_FILES['side_image']['name'])) {
                $sideImage = $heroSlideModel->uploadImage($_FILES['side_image'], 'side');
            }
            
            if (empty($backgroundImage)) {
                $_SESSION['errors'] = ['background_image' => 'Imagem de fundo é obrigatória'];
                $_SESSION['old'] = $_POST;
                return $this->redirect('/admin/hero-slider/criar');
            }
            
        } catch (\Exception $e) {
            $_SESSION['errors'] = ['upload' => $e->getMessage()];
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/hero-slider/criar');
        }
        
        // Obter próxima posição
        $orderPosition = $heroSlideModel->getNextPosition();
        
        $data = [
            'title' => $_POST['title'],
            'title_highlight_1' => $_POST['title_highlight_1'] ?? null,
            'title_highlight_2' => $_POST['title_highlight_2'] ?? null,
            'subtitle' => $_POST['subtitle'],
            'background_image' => $backgroundImage,
            'side_image' => $sideImage,
            'button_1_text' => $_POST['button_1_text'] ?? null,
            'button_1_url' => $_POST['button_1_url'] ?? null,
            'button_1_style' => $_POST['button_1_style'] ?? 'primary',
            'button_2_text' => $_POST['button_2_text'] ?? null,
            'button_2_url' => $_POST['button_2_url'] ?? null,
            'button_2_style' => $_POST['button_2_style'] ?? 'outline',
            'order_position' => $orderPosition,
            'status' => $_POST['status'],
            'created_by' => $_SESSION['user_id']
        ];
        
        $slideId = $heroSlideModel->create($data);
        
        // Audit log
        $auditModel = new AuditLog();
        $auditModel->log('create', 'hero_slides', $slideId, 'Criou slide: ' . $_POST['title']);
        
        $_SESSION['flash']['success'] = 'Slide criado com sucesso!';
        return $this->redirect('/admin/hero-slider');
    }
    
    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $heroSlideModel = new HeroSlide();
        $slide = $heroSlideModel->find($id);
        
        if (!$slide) {
            $_SESSION['flash']['error'] = 'Slide não encontrado.';
            return $this->redirect('/admin/hero-slider');
        }
        
        return $this->view('admin.hero.edit', [
            'pageTitle' => 'Editar Slide',
            'slide' => $slide
        ]);
    }
    
    /**
     * Atualizar slide
     */
    public function update($id)
    {
        $this->validateCsrf();
        
        $heroSlideModel = new HeroSlide();
        $slide = $heroSlideModel->find($id);
        
        if (!$slide) {
            $_SESSION['flash']['error'] = 'Slide não encontrado.';
            return $this->redirect('/admin/hero-slider');
        }
        
        $errors = $this->validate($_POST, [
            'title' => 'required|min:3',
            'subtitle' => 'required|min:10',
            'button_1_text' => 'required',
            'button_1_url' => 'required',
            'status' => 'required|in:active,inactive'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/hero-slider/' . $id . '/editar');
        }
        
        // Upload de novas imagens (se fornecidas)
        $backgroundImage = $slide['background_image'];
        $sideImage = $slide['side_image'];
        
        try {
            if (!empty($_FILES['background_image']['name'])) {
                // Deletar imagem antiga
                $heroSlideModel->deleteImage($slide['background_image']);
                $backgroundImage = $heroSlideModel->uploadImage($_FILES['background_image'], 'background');
            }
            
            if (!empty($_FILES['side_image']['name'])) {
                // Deletar imagem antiga
                if ($slide['side_image']) {
                    $heroSlideModel->deleteImage($slide['side_image']);
                }
                $sideImage = $heroSlideModel->uploadImage($_FILES['side_image'], 'side');
            }
            
        } catch (\Exception $e) {
            $_SESSION['errors'] = ['upload' => $e->getMessage()];
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admin/hero-slider/' . $id . '/editar');
        }
        
        $data = [
            'title' => $_POST['title'],
            'title_highlight_1' => $_POST['title_highlight_1'] ?? null,
            'title_highlight_2' => $_POST['title_highlight_2'] ?? null,
            'subtitle' => $_POST['subtitle'],
            'background_image' => $backgroundImage,
            'side_image' => $sideImage,
            'button_1_text' => $_POST['button_1_text'] ?? null,
            'button_1_url' => $_POST['button_1_url'] ?? null,
            'button_1_style' => $_POST['button_1_style'] ?? 'primary',
            'button_2_text' => $_POST['button_2_text'] ?? null,
            'button_2_url' => $_POST['button_2_url'] ?? null,
            'button_2_style' => $_POST['button_2_style'] ?? 'outline',
            'status' => $_POST['status']
        ];
        
        $heroSlideModel->update($id, $data);
        
        // Audit log
        $auditModel = new AuditLog();
        $auditModel->log('update', 'hero_slides', $id, 'Atualizou slide: ' . $_POST['title']);
        
        $_SESSION['flash']['success'] = 'Slide atualizado com sucesso!';
        return $this->redirect('/admin/hero-slider');
    }
    
    /**
     * Deletar slide
     */
    public function destroy($id)
    {
        $this->validateCsrf();
        
        $heroSlideModel = new HeroSlide();
        $slide = $heroSlideModel->find($id);
        
        if (!$slide) {
            $_SESSION['flash']['error'] = 'Slide não encontrado.';
            return $this->redirect('/admin/hero-slider');
        }
        
        // Deletar imagens
        $heroSlideModel->deleteImage($slide['background_image']);
        if ($slide['side_image']) {
            $heroSlideModel->deleteImage($slide['side_image']);
        }
        
        $heroSlideModel->delete($id);
        
        // Audit log
        $auditModel = new AuditLog();
        $auditModel->log('delete', 'hero_slides', $id, 'Deletou slide: ' . $slide['title']);
        
        $_SESSION['flash']['success'] = 'Slide deletado com sucesso!';
        return $this->redirect('/admin/hero-slider');
    }
    
    /**
     * Atualizar ordem via AJAX
     */
    public function reorder()
    {
        $this->validateCsrf();
        
        header('Content-Type: application/json');
        
        // Decodificar JSON
        $orderJson = $_POST['order'] ?? '[]';
        $order = json_decode($orderJson, true);
        
        if (empty($order) || !is_array($order)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Ordem não fornecida ou inválida',
                'received' => $orderJson
            ]);
            exit;
        }
        
        try {
            $heroSlideModel = new HeroSlide();
            
            foreach ($order as $position => $slideId) {
                $heroSlideModel->updateOrder($slideId, $position + 1);
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Ordem atualizada com sucesso',
                'order' => $order
            ]);
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => 'Erro ao atualizar: ' . $e->getMessage()
            ]);
        }
        
        exit;
    }
}
