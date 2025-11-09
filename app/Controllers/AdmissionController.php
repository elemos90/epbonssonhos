<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Setting;

class AdmissionController extends Controller
{
    /**
     * Página de admissões
     */
    public function index()
    {
        $settingModel = new Setting();
        $settings = $settingModel->getAll();
        
        return $this->view('admissions.index', [
            'pageTitle' => 'Admissões e Bolsas',
            'levels' => getEducationLevels(),
            'settings' => $settings
        ]);
    }
    
    /**
     * Processar formulário de admissão
     */
    public function submit()
    {
        $this->validateCsrf();
        
        $errors = $this->validate($_POST, [
            'student_name' => 'required|min:3',
            'student_birthdate' => 'required',
            'parent_name' => 'required|min:3',
            'parent_email' => 'required|email',
            'parent_phone' => 'required',
            'level_interested' => 'required',
            'consent' => 'required'
        ]);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            return $this->redirect('/admissoes');
        }
        
        // Salvar no banco
        $db = Database::getInstance();
        $sql = "INSERT INTO admissions (student_name, student_birthdate, student_gender, parent_name, 
                parent_email, parent_phone, level_interested, class_interested, message, consent) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $_POST['student_name'],
            $_POST['student_birthdate'],
            $_POST['student_gender'] ?? null,
            $_POST['parent_name'],
            $_POST['parent_email'],
            $_POST['parent_phone'],
            $_POST['level_interested'],
            $_POST['class_interested'] ?? null,
            $_POST['message'] ?? null,
            1
        ]);
        
        // Enviar e-mail de confirmação (implementar depois)
        
        $_SESSION['flash']['success'] = 'Pedido de admissão enviado com sucesso! Entraremos em contacto em breve.';
        return $this->redirect('/admissoes');
    }
}
