@echo off
echo ================================
echo   Escola Privada Bons Sonhos
echo   Iniciando Servidor PHP
echo ================================
echo.

cd /d "%~dp0"

echo Verificando estrutura...
if not exist "public\assets\css\main.css" (
    echo [ERRO] CSS nao encontrado!
    echo Verifique: public\assets\css\main.css
    pause
    exit /b 1
)

echo [OK] CSS encontrado
echo.

echo Iniciando servidor em http://localhost:8000
echo.
echo Pressione Ctrl+C para parar o servidor
echo ================================
echo.

php -S localhost:8000 -t public
