# 🔧 HABILITAR EXTENSÃO GD NO XAMPP

## 🎯 PASSOS RÁPIDOS

### Passo 1: Abrir php.ini

**Localização:**
```
C:\xampp\php\php.ini
```

**Como abrir:**
1. XAMPP Control Panel → Apache → "Config" → "PHP (php.ini)"
2. Ou abrir diretamente o arquivo no editor

---

### Passo 2: Encontrar a linha

**Buscar por:**
```
;extension=gd
```

**Ou buscar:**
```
extension=gd
```

---

### Passo 3: Descomentar (remover o ponto e vírgula)

**ANTES:**
```ini
;extension=gd
```

**DEPOIS:**
```ini
extension=gd
```

**ATENÇÃO:** Remover o `;` do início da linha!

---

### Passo 4: Salvar e reiniciar Apache

1. **Salvar** o arquivo php.ini (Ctrl + S)
2. **XAMPP Control Panel** → Apache → **Stop**
3. **XAMPP Control Panel** → Apache → **Start**

---

## ⚡ MÉTODO RÁPIDO (PowerShell)

Execute como **Administrador**:

```powershell
# Backup do php.ini
Copy-Item C:\xampp\php\php.ini C:\xampp\php\php.ini.backup

# Descomentar extension=gd
(Get-Content C:\xampp\php\php.ini) -replace ';extension=gd', 'extension=gd' | Set-Content C:\xampp\php\php.ini

Write-Host "✅ Extensão GD habilitada!"
Write-Host "⚠️ REINICIE o Apache no XAMPP Control Panel"
```

---

## 🔍 VERIFICAR SE FUNCIONOU

**Opção 1:** Recarregar página
```
http://localhost/epbonssonhos/generate_icons.php
```

**Opção 2:** Verificar no terminal
```powershell
php -m | findstr gd
```

Se aparecer `gd`, está funcionando! ✅

---

## ❌ SE NÃO FUNCIONAR

### Alternativa 1: Usar php.ini correto

XAMPP pode ter 2 arquivos php.ini:
- `C:\xampp\php\php.ini` ← Use este
- `C:\xampp\apache\bin\php.ini` ← Não use

### Alternativa 2: Verificar versão PHP

```powershell
php -v
```

Se for PHP 7.2+, a linha pode ser:
```ini
extension=php_gd2.dll
```

Ou apenas:
```ini
extension=gd2
```

Tente descomentar qualquer linha que tenha "gd"!

---

## ✅ DEPOIS DE HABILITAR

1. ✅ Reiniciar Apache
2. ✅ Recarregar: http://localhost/epbonssonhos/generate_icons.php
3. ✅ Clicar em "Gerar Todos os Ícones"
4. ✅ Aguardar ~5 segundos
5. ✅ Ícones criados! 🎉

---

**HABILITE AGORA E TESTE!** 🚀
