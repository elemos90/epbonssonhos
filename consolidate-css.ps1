# Script para consolidar arquivos CSS
# Escola Privada Bons Sonhos

$cssPath = "public\assets\css"
$backupPath = "$cssPath\backup-original"
$outputFile = "$cssPath\main-consolidated.css"

# Ordem de prioridade dos arquivos (base primeiro, overrides depois)
$cssFiles = @(
    "main.css",
    "components.css",
    "backgrounds.css",
    "improvements.css",
    "calendar.css",
    "hero-dynamic.css",
    "header-fix.css",
    "dark-mode-fixes.css",
    "hero-soft-background.css",
    "hero-fullscreen.css",
    "sharp-professional.css",
    "no-gradients.css",
    "courses-enhanced.css",
    "hero-image-alignment.css",
    "hero-alignment-fix.css",
    "back-to-top-fix.css",
    "hero-mobile-enhanced.css",
    "hero-mobile-force.css",
    "hero-mobile-side-image-bg.css",
    "header-dropdown.css",
    "logo-enhanced.css",
    "calendar-layout-fix.css",
    "lucide-icons.css",
    "professional-compact.css",
    "hero-enhanced.css",
    "responsive.css"
)

Write-Host "🎨 Consolidando arquivos CSS..." -ForegroundColor Cyan
Write-Host ""

# Criar cabeçalho do arquivo consolidado
$header = @"
/* ============================================
   ESCOLA PRIVADA BONS SONHOS
   CSS CONSOLIDADO - Versão Otimizada
   ============================================
   
   Este arquivo foi gerado automaticamente pela consolidação
   de 25 arquivos CSS separados para melhorar performance.
   
   Data de geração: $(Get-Date -Format "yyyy-MM-dd HH:mm:ss")
   
   Ordem de inclusão:
$(($cssFiles | ForEach-Object { "   - $_" }) -join "`n")
   
   ============================================ */

"@

# Iniciar com o cabeçalho
$consolidatedContent = $header

$processedFiles = 0
$totalSize = 0

foreach ($file in $cssFiles) {
    $filePath = Join-Path $cssPath $file
    
    if (Test-Path $filePath) {
        Write-Host "✓ Processando: $file" -ForegroundColor Green
        
        $content = Get-Content $filePath -Raw -Encoding UTF8
        $fileSize = (Get-Item $filePath).Length
        $totalSize += $fileSize
        
        # Adicionar separador e conteúdo
        $consolidatedContent += "`n/* ============================================`n"
        $consolidatedContent += "   ARQUIVO: $file`n"
        $consolidatedContent += "   Tamanho: $([math]::Round($fileSize/1KB, 2)) KB`n"
        $consolidatedContent += "   ============================================ */`n`n"
        $consolidatedContent += $content
        $consolidatedContent += "`n`n"
        
        $processedFiles++
    } else {
        Write-Host "⚠ Arquivo não encontrado: $file" -ForegroundColor Yellow
    }
}

# Salvar arquivo consolidado
$consolidatedContent | Out-File -FilePath $outputFile -Encoding UTF8 -NoNewline

$outputSize = (Get-Item $outputFile).Length
$compressionRatio = [math]::Round((1 - $outputSize / $totalSize) * 100, 2)

Write-Host ""
Write-Host "✅ Consolidação concluída!" -ForegroundColor Green
Write-Host ""
Write-Host "📊 Estatísticas:" -ForegroundColor Cyan
Write-Host "   • Arquivos processados: $processedFiles"
Write-Host "   • Tamanho total original: $([math]::Round($totalSize/1KB, 2)) KB"
Write-Host "   • Tamanho consolidado: $([math]::Round($outputSize/1KB, 2)) KB"
Write-Host "   • Arquivo gerado: $outputFile"
Write-Host ""
Write-Host "🚀 Próximos passos:" -ForegroundColor Yellow
Write-Host "   1. Revisar o arquivo: $outputFile"
Write-Host "   2. Atualizar app\Views\layouts\main.php"
Write-Host "   3. Substituir os 25 <link> por apenas 1"
Write-Host "   4. Testar no navegador"
Write-Host ""
