<script>
// Sistema de Color Picker Avançado
function setupColorPicker(pickerId, textId, previewId, previewBoxId, previewHexId) {
    const picker = document.getElementById(pickerId);
    const textInput = document.getElementById(textId);
    const preview = document.getElementById(previewId);
    const previewBox = document.getElementById(previewBoxId);
    const previewHex = document.getElementById(previewHexId);
    
    // Sincronizar picker com input de texto
    picker.addEventListener('input', function() {
        const color = this.value.toUpperCase();
        textInput.value = color;
        preview.style.background = color;
        previewBox.style.background = color;
        previewHex.textContent = color;
        updateGradientPreview();
    });
    
    // Sincronizar input de texto com picker
    textInput.addEventListener('input', function() {
        let color = this.value.trim();
        
        // Adicionar # se não tiver
        if (color && !color.startsWith('#')) {
            color = '#' + color;
            this.value = color;
        }
        
        // Validar formato HEX
        if (/^#[0-9A-Fa-f]{6}$/.test(color)) {
            picker.value = color;
            preview.style.background = color;
            previewBox.style.background = color;
            previewHex.textContent = color.toUpperCase();
            this.setCustomValidity('');
            updateGradientPreview();
        } else if (color.length === 7) {
            this.setCustomValidity('Código de cor inválido. Use formato: #RRGGBB');
        }
    });
    
    // Converter para maiúsculas ao sair do campo
    textInput.addEventListener('blur', function() {
        if (this.value) {
            this.value = this.value.toUpperCase();
        }
    });
}

// Atualizar preview do gradiente
function updateGradientPreview() {
    const primaryColor = document.getElementById('primary_color_text').value;
    const secondaryColor = document.getElementById('secondary_color_text').value;
    const gradientBox = document.getElementById('preview_gradient');
    
    if (/^#[0-9A-Fa-f]{6}$/.test(primaryColor) && /^#[0-9A-Fa-f]{6}$/.test(secondaryColor)) {
        gradientBox.style.background = `linear-gradient(135deg, ${primaryColor} 0%, ${secondaryColor} 100%)`;
    }
}

// Inicializar color pickers
setupColorPicker('primary_color_picker', 'primary_color_text', 'primary_preview', 'preview_primary', 'preview_primary_hex');
setupColorPicker('secondary_color_picker', 'secondary_color_text', 'secondary_preview', 'preview_secondary', 'preview_secondary_hex');
</script>

<style>
/* Color Picker Styling */
.color-picker-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.color-input-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.color-picker-input {
    width: 60px;
    height: 60px;
    border: 2px solid var(--gray-300);
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
}

.color-picker-input:hover {
    border-color: var(--primary);
    transform: scale(1.05);
}

.color-text-input {
    flex: 1;
    font-family: 'Courier New', monospace;
    font-weight: 600;
    font-size: 1rem;
    text-transform: uppercase;
}

.color-preview {
    width: 60px;
    height: 60px;
    border-radius: 0.5rem;
    border: 2px solid var(--gray-300);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s;
}

.color-preview:hover {
    transform: scale(1.1);
}

/* Colors Preview Section */
.colors-preview-section {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--gray-200);
}

.colors-preview-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.color-preview-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: 0.75rem;
    border: 1px solid var(--gray-200);
    transition: all 0.3s;
}

.color-preview-card:hover {
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.preview-color-box {
    width: 100%;
    height: 80px;
    border-radius: 0.5rem;
    border: 2px solid var(--gray-300);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.preview-gradient-box {
    width: 100%;
    height: 80px;
    border-radius: 0.5rem;
    border: 2px solid var(--gray-300);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.preview-info {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
    width: 100%;
}

.preview-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-700);
}

.preview-hex {
    font-family: 'Courier New', monospace;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--gray-600);
    padding: 0.25rem 0.5rem;
    background: var(--gray-100);
    border-radius: 0.25rem;
}

@media (max-width: 768px) {
    .colors-preview-grid {
        grid-template-columns: 1fr;
    }
}
</style>
