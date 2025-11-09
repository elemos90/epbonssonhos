<div class="page-header">
    <h1 class="page-title">⚙️ Configurações da Escola</h1>
</div>

<form method="POST" action="<?= $url('/admin/configuracoes') ?>" enctype="multipart/form-data">
    <?= $csrf() ?>
    
    <!-- Informações Básicas -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><?= icon('school', 24) ?> Informações Básicas</h2>
        </div>
        <div class="card-body">
            <!-- Logo da Escola -->
            <div class="form-group">
                <label class="form-label">Logo da Escola</label>
                <div style="display: flex; align-items: start; gap: 2rem; flex-wrap: wrap;">
                    <!-- Preview do logo -->
                    <div id="logoPreviewContainer" style="flex-shrink: 0;">
                        <div style="position: relative; width: 200px; height: 200px; border: 2px dashed var(--gray-300); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; background: var(--gray-50); overflow: hidden;">
                            <?php if (!empty($settings['school_logo'])): ?>
                            <img id="logoPreview" src="<?= $asset($settings['school_logo']) ?>" alt="Logo atual" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <?php else: ?>
                            <div id="logoPlaceholder" style="text-align: center; color: var(--gray-400);">
                                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 0.5rem;">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <polyline points="21 15 16 10 5 21"/>
                                </svg>
                                <p style="font-size: 0.875rem;">Nenhum logo</p>
                            </div>
                            <img id="logoPreview" src="" alt="Preview" style="display: none; max-width: 100%; max-height: 100%; object-fit: contain;">
                            <?php endif; ?>
                        </div>
                        <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.5rem; text-align: center;">Preview do logo</p>
                    </div>
                    
                    <!-- Upload control -->
                    <div style="flex: 1; min-width: 300px;">
                        <div class="file-upload-wrapper" style="position: relative;">
                            <input type="file" 
                                   name="school_logo" 
                                   id="logoInput" 
                                   class="form-control" 
                                   accept="image/png,image/jpeg,image/jpg,image/webp,image/gif"
                                   onchange="previewLogo(this)">
                        </div>
                        <small class="form-help" style="display: block; margin-top: 0.5rem;">
                            📋 <strong>Formatos aceitos:</strong> PNG, JPG, WEBP, GIF<br>
                            📏 <strong>Tamanho máximo:</strong> 2MB<br>
                            ✨ <strong>Recomendado:</strong> 400x400px (quadrado)
                        </small>
                        
                        <div id="fileInfo" style="display: none; margin-top: 1rem; padding: 0.75rem; background: var(--gray-50); border-radius: 0.5rem; font-size: 0.875rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                    <polyline points="13 2 13 9 20 9"/>
                                </svg>
                                <strong id="fileName"></strong>
                            </div>
                            <div style="color: var(--gray-600);">
                                <span id="fileSize"></span> • <span id="fileDimensions"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label required">Nome da Escola</label>
                <input type="text" name="school_name" class="form-control" value="<?= $e($settings['school_name'] ?? 'Escola Privada Bons Sonhos') ?>" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label required">Email</label>
                    <input type="email" name="school_email" class="form-control" value="<?= $e($settings['school_email'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Telefone</label>
                    <input type="text" name="school_phone" class="form-control" value="<?= $e($settings['school_phone'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Endereço</label>
                <input type="text" name="school_address" class="form-control" value="<?= $e($settings['school_address'] ?? '') ?>">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Cidade</label>
                    <input type="text" name="school_city" class="form-control" value="<?= $e($settings['school_city'] ?? 'Maputo') ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">NUIT</label>
                    <input type="text" name="school_nuit" class="form-control" value="<?= $e($settings['school_nuit'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contactos e Redes Sociais -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📱 Contactos e Redes Sociais</h2>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="school_whatsapp" class="form-control" value="<?= $e($settings['school_whatsapp'] ?? '') ?>" placeholder="+258879128683">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" value="<?= $e($settings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/...">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" value="<?= $e($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/...">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cores e Aparência -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎨 Cores e Aparência</h2>
            <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem;">
                🎨 Defina as cores identitárias da escola. O tema do site será ajustado automaticamente.
            </p>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Cor Primária -->
                <div class="form-group">
                    <label class="form-label required">Cor Primária</label>
                    <div class="color-picker-wrapper">
                        <div class="color-input-group">
                            <input type="color" 
                                   id="primary_color_picker" 
                                   value="<?= $settings['school_primary_color'] ?? '#5B68F4' ?>"
                                   class="color-picker-input">
                            <input type="text" 
                                   id="primary_color_text"
                                   name="school_primary_color" 
                                   class="form-control color-text-input" 
                                   value="<?= $settings['school_primary_color'] ?? '#5B68F4' ?>"
                                   placeholder="#5B68F4"
                                   pattern="^#[0-9A-Fa-f]{6}$"
                                   required>
                            <div class="color-preview" id="primary_preview" style="background: <?= $settings['school_primary_color'] ?? '#5B68F4' ?>"></div>
                        </div>
                        <small class="form-hint">
                            🎯 Usada em botões, links e destaques principais
                        </small>
                    </div>
                </div>
                
                <!-- Cor Secundária -->
                <div class="form-group">
                    <label class="form-label required">Cor Secundária</label>
                    <div class="color-picker-wrapper">
                        <div class="color-input-group">
                            <input type="color" 
                                   id="secondary_color_picker" 
                                   value="<?= $settings['school_secondary_color'] ?? '#10B981' ?>"
                                   class="color-picker-input">
                            <input type="text" 
                                   id="secondary_color_text"
                                   name="school_secondary_color" 
                                   class="form-control color-text-input" 
                                   value="<?= $settings['school_secondary_color'] ?? '#10B981' ?>"
                                   placeholder="#10B981"
                                   pattern="^#[0-9A-Fa-f]{6}$"
                                   required>
                            <div class="color-preview" id="secondary_preview" style="background: <?= $settings['school_secondary_color'] ?? '#10B981' ?>"></div>
                        </div>
                        <small class="form-hint">
                            🎯 Usada em elementos secundários e ícones
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Preview das Cores -->
            <div class="colors-preview-section">
                <h3 style="font-size: 0.9375rem; font-weight: 600; color: var(--gray-700); margin-bottom: 1rem;">
                    👁️ Preview das Cores
                </h3>
                <div class="colors-preview-grid">
                    <div class="color-preview-card">
                        <div class="preview-color-box" id="preview_primary" style="background: <?= $settings['school_primary_color'] ?? '#5B68F4' ?>"></div>
                        <div class="preview-info">
                            <span class="preview-label">Primária</span>
                            <span class="preview-hex" id="preview_primary_hex"><?= strtoupper($settings['school_primary_color'] ?? '#5B68F4') ?></span>
                        </div>
                    </div>
                    
                    <div class="color-preview-card">
                        <div class="preview-color-box" id="preview_secondary" style="background: <?= $settings['school_secondary_color'] ?? '#10B981' ?>"></div>
                        <div class="preview-info">
                            <span class="preview-label">Secundária</span>
                            <span class="preview-hex" id="preview_secondary_hex"><?= strtoupper($settings['school_secondary_color'] ?? '#10B981') ?></span>
                        </div>
                    </div>
                    
                    <div class="color-preview-card">
                        <div class="preview-gradient-box" id="preview_gradient" style="background: linear-gradient(135deg, <?= $settings['school_primary_color'] ?? '#5B68F4' ?> 0%, <?= $settings['school_secondary_color'] ?? '#10B981' ?> 100%)"></div>
                        <div class="preview-info">
                            <span class="preview-label">Gradiente</span>
                            <span class="preview-hex" style="font-size: 0.75rem;">Primária → Secundária</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex justify-between" style="margin-top: 1.5rem;">
        <a href="<?= $url('/admin/dashboard') ?>" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Salvar Configurações
        </button>
    </div>
</form>

<script>
function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileDimensions = document.getElementById('fileDimensions');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validar tamanho
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert('❌ Arquivo muito grande! Tamanho máximo: 2MB\n\nArquivo selecionado: ' + (file.size / 1024 / 1024).toFixed(2) + 'MB');
            input.value = '';
            return;
        }
        
        // Validar tipo
        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('❌ Formato não permitido!\n\nUse: PNG, JPG, WEBP ou GIF');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            // Criar imagem temporária para obter dimensões
            const img = new Image();
            img.onload = function() {
                // Atualizar preview
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
                
                // Mostrar informações do arquivo
                fileName.textContent = file.name;
                fileSize.textContent = (file.size / 1024).toFixed(1) + ' KB';
                fileDimensions.textContent = img.width + ' × ' + img.height + ' px';
                fileInfo.style.display = 'block';
                
                // Alert se dimensões não forem ideais
                if (img.width < 200 || img.height < 200) {
                    alert('⚠️ Atenção: Logo muito pequeno\n\nRecomendamos pelo menos 400x400px para melhor qualidade.\n\nDimensões atuais: ' + img.width + 'x' + img.height + 'px');
                }
                
                // Destacar container temporariamente
                const container = document.getElementById('logoPreviewContainer');
                container.style.transition = 'transform 0.3s';
                container.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    container.style.transform = 'scale(1)';
                }, 300);
            };
            img.src = e.target.result;
        };
        
        reader.readAsDataURL(file);
    }
}

// Adicionar destaque visual ao passar arquivo sobre o input
const logoInput = document.getElementById('logoInput');
if (logoInput) {
    logoInput.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--primary)';
        this.style.background = 'rgba(37, 99, 235, 0.05)';
    });
    
    logoInput.addEventListener('dragleave', function() {
        this.style.borderColor = '';
        this.style.background = '';
    });
    
    logoInput.addEventListener('drop', function() {
        this.style.borderColor = '';
        this.style.background = '';
    });
}
</script>

<?php include __DIR__ . '/color-picker-script.php'; ?>
