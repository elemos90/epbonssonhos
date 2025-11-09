# 🔧 CORRIGIR ERRO 500 (Internal Server Error)

## 🎯 PASSO A PASSO

### PASSO 1: Diagnóstico

**Acesse:** http://localhost/epbonssonhos/check_error.php

Isso vai mostrar exatamente onde está o problema.

**Resultados possíveis:**
- ✓ Tudo OK → Problema está no .htaccess
- ✗ Arquivos não encontrados → Problema de caminho
- ✗ Erro ao carregar → Problema de sintaxe PHP

---

### PASSO 2: Verificar Log do Apache

**Windows (XAMPP):**
```
C:\xampp\apache\logs\error.log
```

**Abra o arquivo e veja a última linha de erro**

Vai mostrar algo como:
```
[Fri Nov 08 21:30:00 2025] [error] PHP Parse error: ...
```

---

### PASSO 3: Simplificar .htaccess (TEMPORÁRIO)

Se o check_error.php funcionar mas test_security_simple.php não, o problema é o .htaccess.

**FAÇA BACKUP:**
```powershell
# No PowerShell na pasta do projeto:
Copy-Item .htaccess .htaccess.full_backup
```

**SUBSTITUA .htaccess pelo mínimo:**
```powershell
Copy-Item .htaccess_minimal .htaccess
```

**TESTE NOVAMENTE:**
http://localhost/epbonssonhos/test_security_simple.php

Se funcionar → Problema era no .htaccess (adicionar regras gradualmente)

---

### PASSO 4: Verificar mod_headers

O erro pode ser causado por módulos Apache não habilitados.

**Verificar em:** `C:\xampp\apache\conf\httpd.conf`

**Buscar e descomentar (remover #):**
```apache
LoadModule headers_module modules/mod_headers.so
LoadModule deflate_module modules/mod_deflate.so
LoadModule expires_module modules/mod_expires.so
LoadModule rewrite_module modules/mod_rewrite.so
```

**Reiniciar Apache:**
- XAMPP Control Panel → Stop → Start

---

### PASSO 5: Verificar PHP

**Criar arquivo:** `c:\xampp\htdocs\epbonssonhos\info.php`

```php
<?php
phpinfo();
?>
```

**Acesse:** http://localhost/epbonssonhos/info.php

**Verificar:**
- PHP Version (deve ser 7.4+)
- GD extension (para ícones PWA)
- Session support

---

## 🐛 ERROS COMUNS

### Erro 1: "PHP Parse error"

**Causa:** Sintaxe incorreta em algum arquivo PHP

**Solução:** O log mostrará qual arquivo e linha

---

### Erro 2: ".htaccess: Invalid command"

**Causa:** Módulo Apache não habilitado

**Solução:** 
1. Editar `httpd.conf`
2. Descomentar módulos necessários
3. Reiniciar Apache

---

### Erro 3: "Call to undefined function"

**Causa:** Helper não carregado corretamente

**Solução:**
```php
// Verificar caminhos em test_security_simple.php
require_once __DIR__ . '/app/Helpers/CSRF.php';  // Caminho absoluto
```

---

### Erro 4: "Headers already sent"

**Causa:** Output antes de session_start()

**Solução:** Garantir session_start() no topo do arquivo

---

## 🔍 COMANDOS ÚTEIS

### Ver últimas linhas do log de erro:
```powershell
Get-Content C:\xampp\apache\logs\error.log -Tail 20
```

### Verificar sintaxe PHP:
```powershell
php -l arquivo.php
```

### Testar .htaccess:
```bash
# Renomear temporariamente
Rename-Item .htaccess .htaccess.disabled

# Testar site sem .htaccess

# Se funcionar, problema está no .htaccess
```

---

## 📋 CHECKLIST RÁPIDO

```
□ Acessou check_error.php → Resultado?
□ Verificou error.log do Apache → Qual erro?
□ Testou com .htaccess_minimal → Funcionou?
□ Módulos Apache habilitados?
□ PHP versão 7.4+?
□ Extensão GD habilitada?
```

---

## 🚀 SOLUÇÃO RÁPIDA (90% dos casos)

### Opção A: Desabilitar temporariamente segurança do .htaccess

```bash
# Backup
Copy-Item .htaccess .htaccess.backup

# Usar versão minimal
Copy-Item .htaccess_minimal .htaccess

# Testar
# http://localhost/epbonssonhos/test_security_simple.php
```

### Opção B: Habilitar módulos Apache

```apache
# Em C:\xampp\apache\conf\httpd.conf
# Descomentar:
LoadModule headers_module modules/mod_headers.so
LoadModule deflate_module modules/mod_deflate.so
LoadModule expires_module modules/mod_expires.so

# Reiniciar Apache
```

---

## 📞 SE AINDA NÃO FUNCIONAR

**Me envie o resultado de:**

1. http://localhost/epbonssonhos/check_error.php
2. Últimas 10 linhas de `C:\xampp\apache\logs\error.log`
3. Resultado de:
```powershell
php -v
```

---

**DIAGNÓSTICO PRIMEIRO, DEPOIS CORREÇÃO!** 🔍

**Próximo passo:** Acesse check_error.php e me diga o resultado
