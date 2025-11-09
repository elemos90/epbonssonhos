<?php

namespace App\Controllers;

use App\Helpers\IconGenerator;

class PWAController extends Controller
{
    /**
     * Gera ícones PWA a partir do logo
     */
    public function generateIcons()
    {
        try {
            $generator = new IconGenerator();
            $result = $generator->generateAllIcons();
            
            $this->jsonResponse([
                'success' => true,
                'message' => "Ícones gerados com sucesso!",
                'data' => $result
            ]);
            
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Erro ao gerar ícones: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Verifica status dos ícones
     */
    public function checkIcons()
    {
        try {
            $generator = new IconGenerator();
            $allExist = $generator->allIconsExist();
            
            $this->jsonResponse([
                'success' => true,
                'iconsExist' => $allExist,
                'message' => $allExist ? 'Todos os ícones existem' : 'Ícones precisam ser gerados'
            ]);
            
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Regenera todos os ícones (força recriação)
     */
    public function regenerateIcons()
    {
        try {
            $generator = new IconGenerator();
            $result = $generator->regenerateAllIcons();
            
            $this->jsonResponse([
                'success' => true,
                'message' => "Ícones regenerados com sucesso!",
                'data' => $result
            ]);
            
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Erro ao regenerar ícones: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Helper para resposta JSON
     */
    private function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
