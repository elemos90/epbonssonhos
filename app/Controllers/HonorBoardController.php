<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\HonorBoard;
use App\Models\Setting;

class HonorBoardController extends Controller
{
    /**
     * Quadro de Honra
     */
    public function index()
    {
        $honorModel = new HonorBoard();
        $settingModel = new Setting();
        
        // Filtros
        $filters = [
            'level' => $_GET['level'] ?? null,
            'class' => $_GET['class'] ?? null,
            'period' => $_GET['period'] ?? null,
            'year' => $_GET['year'] ?? date('Y'),
            'distinction' => $_GET['distinction'] ?? null
        ];
        
        $records = $honorModel->getPublished($filters);
        
        // Configuração global de máscara
        $globalMask = (bool)$settingModel->get('mask_lastnames', false);
        
        // Formatar nomes
        foreach ($records as &$record) {
            $record['display_name'] = $honorModel->getDisplayName($record, $globalMask);
        }
        
        return $this->view('honor.index', [
            'pageTitle' => 'Quadro de Honra',
            'honorStudents' => $records,
            'filters' => $filters,
            'levels' => getEducationLevels()
        ]);
    }
    
    /**
     * Exportar para PDF/CSV
     */
    public function export($format = 'csv')
    {
        $honorModel = new HonorBoard();
        
        $filters = [
            'level' => $_GET['level'] ?? null,
            'class' => $_GET['class'] ?? null,
            'period' => $_GET['period'] ?? null,
            'year' => $_GET['year'] ?? date('Y'),
            'distinction' => $_GET['distinction'] ?? null
        ];
        
        if ($format === 'csv') {
            $csv = $honorModel->exportToCsv($filters);
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="quadro-honra-' . date('Y-m-d') . '.csv"');
            
            echo "\xEF\xBB\xBF"; // UTF-8 BOM
            echo $csv;
            exit;
        }
        
        // Para PDF, você pode usar uma biblioteca como TCPDF ou mPDF
        // Por enquanto, retornar erro
        http_response_code(501);
        die('Formato não implementado');
    }
}
