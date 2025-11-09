<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Setting;
use App\Models\AuditLog;

class SettingsController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(['direcao']);
    }
    
    /**
     * Mostrar configurações
     */
    public function index()
    {
        $settingModel = new Setting();
        $settings = $settingModel->getAll();
        
        return $this->view('admin.settings.index', [
            'pageTitle' => 'Configurações da Escola',
            'settings' => $settings
        ]);
    }
    
    /**
     * Atualizar configurações
     */
    public function update()
    {
        $this->validateCsrf();
        
        $settingModel = new Setting();
        
        // Processar upload do logo se houver
        if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleLogoUpload($_FILES['school_logo']);
            
            if ($uploadResult['success']) {
                $settingModel->set('school_logo', $uploadResult['path']);
            } else {
                $_SESSION['flash']['error'] = $uploadResult['error'];
                return $this->redirect('/admin/configuracoes');
            }
        }
        
        $fields = [
            'school_name', 'school_email', 'school_phone', 'school_whatsapp',
            'school_address', 'school_city', 'school_country', 'school_nuit',
            'school_primary_color', 'school_secondary_color', 'mask_lastnames',
            'consent_text', 'facebook_url', 'instagram_url', 'twitter_url',
            'youtube_url', 'linkedin_url', 'office_hours'
        ];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $value = $field === 'mask_lastnames' ? (int)$_POST[$field] : $_POST[$field];
                $settingModel->set($field, $value);
            }
        }
        
        // Log
        $auditLog = new AuditLog();
        $auditLog->log('updated', 'settings', null, 'Atualizou configurações da escola');
        
        $_SESSION['flash']['success'] = 'Configurações atualizadas com sucesso';
        return $this->redirect('/admin/configuracoes');
    }
    
    /**
     * Processar upload do logo
     */
    protected function handleLogoUpload($file)
    {
        // Verificar se houve erro no upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE => 'Arquivo excede o tamanho máximo permitido pelo servidor.',
                UPLOAD_ERR_FORM_SIZE => 'Arquivo excede o tamanho máximo do formulário.',
                UPLOAD_ERR_PARTIAL => 'Upload foi feito parcialmente.',
                UPLOAD_ERR_NO_FILE => 'Nenhum arquivo foi enviado.',
                UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária ausente.',
                UPLOAD_ERR_CANT_WRITE => 'Falha ao escrever arquivo no disco.',
                UPLOAD_ERR_EXTENSION => 'Upload bloqueado por extensão PHP.'
            ];
            $errorMsg = $errors[$file['error']] ?? 'Erro desconhecido no upload.';
            return ['success' => false, 'error' => $errorMsg];
        }
        
        // Validar tipo de arquivo
        $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'error' => 'Formato de arquivo não permitido. Use PNG, JPG, WEBP ou GIF.'];
        }
        
        // Validar tamanho (2MB)
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'Arquivo muito grande. Tamanho máximo: 2MB.'];
        }
        
        // Criar diretório se não existir
        $uploadDir = PUBLIC_PATH . '/assets/images';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                return ['success' => false, 'error' => 'Erro ao criar diretório de upload.'];
            }
        }
        
        // Verificar permissões de escrita
        if (!is_writable($uploadDir)) {
            return ['success' => false, 'error' => 'Diretório de upload sem permissão de escrita.'];
        }
        
        // Gerar nome único para o arquivo com timestamp
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'logo-' . time() . '.' . $extension;
        $filePath = $uploadDir . '/' . $fileName;
        
        // Obter logo antigo da configuração
        $settingModel = new Setting();
        $oldLogo = $settingModel->get('school_logo');
        
        // Mover arquivo
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            return ['success' => false, 'error' => 'Erro ao salvar arquivo. Verifique as permissões.'];
        }
        
        // Remover logo antigo se existir e for diferente
        if ($oldLogo && file_exists(PUBLIC_PATH . '/assets/' . $oldLogo)) {
            @unlink(PUBLIC_PATH . '/assets/' . $oldLogo);
        }
        
        // Gerar ícones PWA automaticamente a partir do novo logo
        try {
            require_once __DIR__ . '/../../Helpers/IconGenerator.php';
            $iconGenerator = new \App\Helpers\IconGenerator($filePath);
            $iconResult = $iconGenerator->generateAllIcons();
            
            // Log dos ícones gerados (opcional)
            error_log("PWA Icons gerados: " . $iconResult['success'] . " sucesso, " . $iconResult['errors'] . " erros");
        } catch (\Exception $e) {
            // Não falhar o upload se a geração de ícones falhar
            error_log("Aviso: Erro ao gerar ícones PWA - " . $e->getMessage());
        }
        
        return ['success' => true, 'path' => 'images/' . $fileName];
    }
}
