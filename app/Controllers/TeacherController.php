<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Teacher;

class TeacherController extends Controller
{
    /**
     * Diretório de docentes
     */
    public function index()
    {
        $teacherModel = new Teacher();
        
        $filters = [
            'role' => $_GET['role'] ?? null
        ];
        
        $teachers = $teacherModel->getActive($filters);
        
        return $this->view('teachers.index', [
            'pageTitle' => 'Corpo Docente',
            'teachers' => $teachers,
            'filters' => $filters
        ]);
    }
    
    /**
     * Perfil do docente
     */
    public function show($id)
    {
        $teacherModel = new Teacher();
        $teacher = $teacherModel->find($id);
        
        if (!$teacher || $teacher['status'] !== 'active') {
            http_response_code(404);
            return $this->view('errors.404', ['pageTitle' => 'Não encontrado']);
        }
        
        return $this->view('teachers.show', [
            'pageTitle' => $teacher['name'],
            'teacher' => $teacher
        ]);
    }
}
