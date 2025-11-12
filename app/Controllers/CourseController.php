<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Teacher;

class CourseController extends Controller
{
    /**
     * Redirect to homepage section (Níveis de Ensino)
     */
    public function index()
    {
        // Redirect to homepage section to avoid duplicate content
        header('Location: ' . url('/#niveis-ensino'));
        exit;
    }
    
    /**
     * Detalhes do curso/nível
     */
    public function show($level)
    {
        $courseModel = new Course();
        $teacherModel = new Teacher();
        
        $course = $courseModel->getByLevel($level);
        
        if (!$course) {
            http_response_code(404);
            return $this->view('errors.404', ['pageTitle' => 'Não encontrado']);
        }
        
        // Buscar docentes deste nível (se houver relação)
        // Por enquanto, buscar todos os docentes ativos
        $teachers = $teacherModel->getActive();
        
        return $this->view('courses.show', [
            'pageTitle' => $course['title'],
            'course' => $course,
            'teachers' => $teachers
        ]);
    }
}
