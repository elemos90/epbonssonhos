<?php

namespace App\Helpers;

class PWAInitializer
{
    /**
     * Inicializa PWA gerando ícones se necessário
     */
    public static function initialize()
    {
        // Verificar se já rodou nesta sessão
        if (isset($_SESSION['pwa_initialized'])) {
            return;
        }
        
        try {
            $generator = new IconGenerator();
            
            // Gerar apenas se necessário
            if (!$generator->allIconsExist()) {
                $result = $generator->generateAllIcons();
                
                // Log de sucesso
                if ($result['success'] > 0) {
                    error_log("✅ PWA: {$result['success']} ícones gerados automaticamente");
                }
                
                if ($result['errors'] > 0) {
                    error_log("⚠️ PWA: {$result['errors']} ícones falharam ao gerar");
                }
            }
            
            // Marcar como inicializado nesta sessão
            $_SESSION['pwa_initialized'] = true;
            
        } catch (\Exception $e) {
            error_log("❌ PWA: Erro na inicialização - " . $e->getMessage());
        }
    }
    
    /**
     * Força reinicialização
     */
    public static function forceReinitialize()
    {
        unset($_SESSION['pwa_initialized']);
        self::initialize();
    }
}
