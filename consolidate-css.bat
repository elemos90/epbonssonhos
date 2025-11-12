@echo off
REM Script de Consolidação de CSS
REM Escola Privada Bons Sonhos

echo.
echo ========================================
echo   CONSOLIDACAO DE CSS
echo   Escola Privada Bons Sonhos
echo ========================================
echo.

REM Verificar se PHP está disponível
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERRO] PHP nao encontrado no PATH
    echo Por favor, adicione o PHP ao PATH ou execute manualmente:
    echo php scripts\consolidate-css.php
    pause
    exit /b 1
)

REM Executar script de consolidação
php scripts\consolidate-css.php

echo.
echo ========================================
echo   CONSOLIDACAO CONCLUIDA
echo ========================================
echo.
echo Proximos passos:
echo 1. Teste a homepage: http://localhost/epbonssonhos/public
echo 2. Verifique o modo claro/escuro
echo 3. Teste responsividade mobile
echo 4. Valide todas as paginas
echo.

pause
