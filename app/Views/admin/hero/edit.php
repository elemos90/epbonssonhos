<?php
// Fallback para helpers se não existirem
if (!isset($old)) {
    $old = function($key, $default = '') {
        return $_SESSION['old'][$key] ?? $default;
    };
}
if (!isset($errors)) {
    $errors = function($key) {
        return isset($_SESSION['errors'][$key]);
    };
}
if (!isset($error)) {
    $error = function($key) {
        if (!isset($_SESSION['errors'][$key])) return '';
        $err = $_SESSION['errors'][$key];
        $msg = is_array($err) ? $err[0] : $err;
        return $msg ? '<span class="form-error">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</span>' : '';
    };
}
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Editar Slide</h1>
        <p class="page-subtitle"><?= $e($slide['title']) ?></p>
    </div>
    <a href="<?= $url('/admin/hero-slider') ?>" class="btn btn-outline">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        Voltar
    </a>
</div>

<div class="card">
    <form method="POST" action="<?= $url('/admin/hero-slider/' . $slide['id'] . '/atualizar') ?>" enctype="multipart/form-data">
        <?= $csrf() ?>
        
        <div class="card-body">
            
            <!-- Preview das Imagens Atuais -->
            <div class="current-images-preview">
                <div class="preview-item">
                    <label>Imagem de Fundo Atual:</label>
                    <img src="<?= $asset($slide['background_image']) ?>" alt="Fundo" style="max-width: 300px; border-radius: 8px;">
                </div>
                <?php if ($slide['side_image']): ?>
                <div class="preview-item">
                    <label>Imagem Lateral Atual:</label>
                    <img src="<?= $asset($slide['side_image']) ?>" alt="Lateral" style="max-width: 200px; border-radius: 8px;">
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Título -->
            <div class="form-group">
                <label for="title" class="form-label required">Título Principal</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       class="form-control <?= $errors('title') ? 'is-invalid' : '' ?>"
                       value="<?= $old('title', $slide['title']) ?>"
                       required>
                <?= $error('title') ?>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_highlight_1" class="form-label">1ª Palavra Destacada</label>
                        <input type="text" 
                               id="title_highlight_1" 
                               name="title_highlight_1" 
                               class="form-control"
                               value="<?= $old('title_highlight_1', $slide['title_highlight_1']) ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_highlight_2" class="form-label">2ª Palavra Destacada</label>
                        <input type="text" 
                               id="title_highlight_2" 
                               name="title_highlight_2" 
                               class="form-control"
                               value="<?= $old('title_highlight_2', $slide['title_highlight_2']) ?>">
                    </div>
                </div>
            </div>
            
            <!-- Subtítulo -->
            <div class="form-group">
                <label for="subtitle" class="form-label required">Subtítulo / Descrição</label>
                <textarea id="subtitle" 
                          name="subtitle" 
                          class="form-control <?= $errors('subtitle') ? 'is-invalid' : '' ?>"
                          rows="3"
                          required><?= $old('subtitle', $slide['subtitle']) ?></textarea>
                <?= $error('subtitle') ?>
            </div>
            
            <!-- Imagens -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="background_image" class="form-label">Nova Imagem/GIF de Fundo</label>
                        <input type="file" 
                               id="background_image" 
                               name="background_image" 
                               class="form-control <?= $errors('background_image') ? 'is-invalid' : '' ?>"
                               accept="image/jpeg,image/jpg,image/png,image/webp,image/gif"
                               onchange="previewImage(this, 'background_preview')">
                        <?= $error('background_image') ?>
                        <?= $error('upload') ?>
                        <small class="form-hint">
                            📸 <strong>Formatos:</strong> JPG, PNG, WEBP, GIF (animado)<br>
                            📏 <strong>Tamanho máximo:</strong> 10MB<br>
                            ✨ <strong>Recomendado:</strong> 1920x1080px | Deixe vazio para manter atual
                        </small>
                        <div id="background_preview" class="image-preview" style="display: none; margin-top: 0.5rem;">
                            <img src="" alt="Preview" style="max-width: 300px; border-radius: 8px; border: 2px dashed var(--gray-300);">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="side_image" class="form-label">Nova Imagem/GIF Lateral</label>
                        <input type="file" 
                               id="side_image" 
                               name="side_image" 
                               class="form-control"
                               accept="image/jpeg,image/jpg,image/png,image/webp,image/gif"
                               onchange="previewImage(this, 'side_preview')">
                        <small class="form-hint">
                            📸 <strong>Formatos:</strong> JPG, PNG, WEBP, GIF (animado)<br>
                            📏 <strong>Tamanho máximo:</strong> 10MB<br>
                            ✨ <strong>Recomendado:</strong> 600x800px | Deixe vazio para manter atual
                        </small>
                        <div id="side_preview" class="image-preview" style="display: none; margin-top: 0.5rem;">
                            <img src="" alt="Preview" style="max-width: 300px; border-radius: 8px; border: 2px dashed var(--gray-300);">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Botão 1 -->
            <div class="form-section-title">Botão 1</div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_1_text" class="form-label required">Texto do Botão</label>
                        <input type="text" 
                               id="button_1_text" 
                               name="button_1_text" 
                               class="form-control"
                               value="<?= $old('button_1_text', $slide['button_1_text']) ?>"
                               required>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_1_url_select" class="form-label required">URL do Botão</label>
                        <select id="button_1_url_select" class="form-control url-selector" data-target="button_1_url">
                            <option value="">-- Selecione uma página --</option>
                            <option value="/">🏠 Página Inicial</option>
                            <option value="/sobre">ℹ️ Sobre Nós</option>
                            <option value="/programas">📚 Programas de Ensino</option>
                            <option value="/admissoes">📝 Admissões/Inscrições</option>
                            <option value="/noticias">📰 Notícias</option>
                            <option value="/eventos">📅 Eventos</option>
                            <option value="/contato">📧 Contato</option>
                            <option value="/galeria">🖼️ Galeria</option>
                            <option value="custom">✏️ URL Personalizada...</option>
                        </select>
                        <input type="text" 
                               id="button_1_url" 
                               name="button_1_url" 
                               class="form-control custom-url-input"
                               value="<?= $old('button_1_url', $slide['button_1_url']) ?>"
                               placeholder="Digite a URL personalizada"
                               style="margin-top: 0.5rem; display: none;"
                               required>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_1_style" class="form-label">Estilo do Botão</label>
                        <select id="button_1_style" name="button_1_style" class="form-control">
                            <option value="primary" <?= $old('button_1_style', $slide['button_1_style']) === 'primary' ? 'selected' : '' ?>>Primário (Azul)</option>
                            <option value="secondary" <?= $old('button_1_style', $slide['button_1_style']) === 'secondary' ? 'selected' : '' ?>>Secundário (Verde)</option>
                            <option value="outline" <?= $old('button_1_style', $slide['button_1_style']) === 'outline' ? 'selected' : '' ?>>Outline (Borda)</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Botão 2 -->
            <div class="form-section-title">Botão 2 (Opcional)</div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_2_text" class="form-label">Texto do Botão</label>
                        <input type="text" 
                               id="button_2_text" 
                               name="button_2_text" 
                               class="form-control"
                               value="<?= $old('button_2_text', $slide['button_2_text']) ?>">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_2_url_select" class="form-label">URL do Botão</label>
                        <select id="button_2_url_select" class="form-control url-selector" data-target="button_2_url">
                            <option value="">-- Selecione uma página --</option>
                            <option value="/">🏠 Página Inicial</option>
                            <option value="/sobre">ℹ️ Sobre Nós</option>
                            <option value="/programas">📚 Programas de Ensino</option>
                            <option value="/admissoes">📝 Admissões/Inscrições</option>
                            <option value="/noticias">📰 Notícias</option>
                            <option value="/eventos">📅 Eventos</option>
                            <option value="/contato">📧 Contato</option>
                            <option value="/galeria">🖼️ Galeria</option>
                            <option value="custom">✏️ URL Personalizada...</option>
                        </select>
                        <input type="text" 
                               id="button_2_url" 
                               name="button_2_url" 
                               class="form-control custom-url-input"
                               value="<?= $old('button_2_url', $slide['button_2_url']) ?>"
                               placeholder="Digite a URL personalizada"
                               style="margin-top: 0.5rem; display: none;">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="button_2_style" class="form-label">Estilo do Botão</label>
                        <select id="button_2_style" name="button_2_style" class="form-control">
                            <option value="primary" <?= $old('button_2_style', $slide['button_2_style']) === 'primary' ? 'selected' : '' ?>>Primário (Azul)</option>
                            <option value="secondary" <?= $old('button_2_style', $slide['button_2_style']) === 'secondary' ? 'selected' : '' ?>>Secundário (Verde)</option>
                            <option value="outline" <?= $old('button_2_style', $slide['button_2_style']) === 'outline' ? 'selected' : '' ?>>Outline (Borda)</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Status -->
            <div class="form-group">
                <label for="status" class="form-label required">Status</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="active" <?= $old('status', $slide['status']) === 'active' ? 'selected' : '' ?>>Ativo</option>
                    <option value="inactive" <?= $old('status', $slide['status']) === 'inactive' ? 'selected' : '' ?>>Inativo</option>
                </select>
            </div>
            
        </div>
        
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Atualizar Slide
            </button>
            <a href="<?= $url('/admin/hero-slider') ?>" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<style>
.form-section-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--gray-900);
    margin: 2rem 0 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--gray-200);
}

.current-images-preview {
    display: flex;
    gap: 2rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: 8px;
}

.preview-item label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--gray-700);
}

.preview-item img {
    display: block;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.url-selector {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.custom-url-input {
    transition: all 0.3s ease;
}
</style>

<script>
// Sistema de URL Selector inteligente
document.addEventListener('DOMContentLoaded', function() {
    const selectors = document.querySelectorAll('.url-selector');
    
    selectors.forEach(selector => {
        const targetId = selector.dataset.target;
        const inputField = document.getElementById(targetId);
        const currentValue = inputField.value;
        
        // Inicializar: verificar se a URL atual está na lista
        initializeSelector(selector, inputField, currentValue);
        
        // Evento de mudança
        selector.addEventListener('change', function() {
            handleSelectorChange(this, inputField);
        });
    });
    
    function initializeSelector(selector, inputField, currentValue) {
        if (!currentValue) {
            return; // Nada a fazer se estiver vazio
        }
        
        // Verificar se a URL atual existe nas opções
        let optionExists = false;
        for (let option of selector.options) {
            if (option.value === currentValue) {
                selector.value = currentValue;
                optionExists = true;
                break;
            }
        }
        
        // Se não existir, é uma URL personalizada
        if (!optionExists && currentValue !== '') {
            selector.value = 'custom';
            inputField.style.display = 'block';
            inputField.required = (selector.id === 'button_1_url_select');
        }
    }
    
    function handleSelectorChange(selector, inputField) {
        const selectedValue = selector.value;
        
        if (selectedValue === 'custom') {
            // Mostrar input personalizado
            inputField.style.display = 'block';
            inputField.focus();
            inputField.required = (selector.id === 'button_1_url_select');
            
            // Limpar valor se era uma URL pré-definida
            if (inputField.value && inputField.value.charAt(0) === '/') {
                const optionExists = Array.from(selector.options).some(opt => opt.value === inputField.value);
                if (optionExists) {
                    inputField.value = '';
                }
            }
        } else if (selectedValue === '') {
            // Opção vazia selecionada
            inputField.style.display = 'none';
            inputField.value = '';
            inputField.required = false;
        } else {
            // URL pré-definida selecionada
            inputField.style.display = 'none';
            inputField.value = selectedValue;
            inputField.required = (selector.id === 'button_1_url_select');
        }
    }
});

// Preview de imagens/GIFs
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const img = preview.querySelector('img');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validar tamanho (10MB)
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('❌ Arquivo muito grande!\n\nTamanho máximo: 10MB\nArquivo selecionado: ' + (file.size / 1024 / 1024).toFixed(2) + 'MB');
            input.value = '';
            preview.style.display = 'none';
            return;
        }
        
        // Validar tipo
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('❌ Formato não permitido!\n\nUse: JPG, PNG, WEBP ou GIF');
            input.value = '';
            preview.style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
            
            // Indicar se é GIF animado
            if (file.type === 'image/gif') {
                const label = input.previousElementSibling;
                if (label && !label.querySelector('.gif-badge')) {
                    const badge = document.createElement('span');
                    badge.className = 'gif-badge';
                    badge.textContent = '🎬 GIF Animado';
                    badge.style.cssText = 'margin-left: 0.5rem; padding: 0.25rem 0.5rem; background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white; border-radius: 4px; font-size: 0.75rem; font-weight: 600;';
                    label.appendChild(badge);
                }
            }
        };
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        img.src = '';
    }
}
</script>
