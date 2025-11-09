# 🔧 SOLUÇÃO: Erro "Call to undefined function cart()"

## ❌ PROBLEMA

**Erro:**
```
Fatal error: Uncaught Error: Call to undefined function cart()
Line 78: app/Views/admin/hero/index.php
```

**Mas a linha 78 tem:** `<?= csrf() ?>` não `cart()`!

---

## 🎯 CAUSA

**CACHE DO PHP (OPcache)**

O servidor PHP está executando uma versão antiga do arquivo que está em cache. Mesmo que você tenha atualizado o código, o PHP continua usando a versão antiga em memória.

---

## ✅ SOLUÇÃO (3 OPÇÕES)

### Opção 1: Reiniciar Servidor PHP (Mais Simples)

```powershell
# 1. Parar servidor completamente
Ctrl + C

# 2. Aguardar 5 segundos

# 3. Reiniciar
php -S localhost:8000 -t public

# 4. Testar
http://localhost:8000/admin/hero-slider
```

---

### Opção 2: Limpar Cache e Reiniciar

```powershell
# 1. Executar script de limpeza
php clear-cache.php

# 2. Parar servidor
Ctrl + C

# 3. Reiniciar
php -S localhost:8000 -t public

# 4. Testar
http://localhost:8000/admin/hero-slider
```

---

### Opção 3: Usar XAMPP (Recomendado)

Já que você tem XAMPP instalado (vi o phpMyAdmin), use-o!

```powershell
# 1. Parar servidor embutido
Ctrl + C

# 2. Iniciar Apache no XAMPP
# (Abra XAMPP Control Panel → Start Apache)

# 3. Acessar via XAMPP
http://localhost/epbonssonhos/admin/hero-slider

# Login: admin@epbonssonhos.co.mz / admin
```

**Por que XAMPP é melhor:**
- ✅ Sem problemas de cache
- ✅ Mais estável
- ✅ Uploads funcionam melhor
- ✅ .htaccess funciona
- ✅ Mais próximo de produção

---

## 🔍 VERIFICAÇÕES

### Antes de testar:

**1. Verificar se migração está OK:**
```sql
-- No phpMyAdmin
SELECT COUNT(*) FROM hero_slides;
-- Deve retornar: 3
```

**2. Verificar se arquivos estão corretos:**
```powershell
# Ver linha 78 do index.php
Get-Content app\Views\admin\hero\index.php | Select-Object -Index 77
# Deve mostrar: <?= csrf() ?>
```

---

## 🚀 TESTANDO

Após reiniciar:

**1. Limpar cache do navegador:**
```
Ctrl + Shift + R
```

**2. Acessar admin:**
```
http://localhost:8000/admin/hero-slider
```

**3. Deve mostrar:**
- ✅ Lista de 3 slides
- ✅ Cards estilizados
- ✅ Sem erros PHP

---

## 🐛 SE AINDA NÃO FUNCIONAR

### Teste 1: Verificar qual arquivo está sendo executado

Adicione temporariamente na linha 1 de `app/Views/admin/hero/index.php`:

```php
<?php die('Arquivo correto carregado!'); ?>
```

Se ainda der erro de `cart()`, o PHP está lendo arquivo errado!

### Teste 2: Desabilitar OPcache temporariamente

Crie arquivo `php.ini` na pasta do projeto:

```ini
[PHP]
opcache.enable=0
```

Reinicie servidor:
```powershell
php -S localhost:8000 -t public -c php.ini
```

### Teste 3: Usar XAMPP (definitivo)

```
http://localhost/epbonssonhos/admin/hero-slider
```

---

## 📊 COMPARAÇÃO

| Método | Cache? | Estabilidade | Recomendação |
|--------|--------|--------------|--------------|
| **XAMPP** | ❌ Não | ⭐⭐⭐⭐⭐ | ✅ **MELHOR** |
| **Servidor Embutido** | ⚠️ Sim | ⭐⭐⭐ | ⚠️ Dev apenas |

---

## ✅ SOLUÇÃO RECOMENDADA

### 🎯 Use XAMPP!

```
1. Pare servidor embutido (Ctrl + C)
2. Inicie Apache no XAMPP
3. Acesse: http://localhost/epbonssonhos/admin/hero-slider
4. Tudo funcionará perfeitamente! ✅
```

**Vantagens:**
- Zero problemas de cache
- Mais rápido
- Mais confiável
- Upload de imagens funciona melhor

---

## 🔧 DEPOIS DE RESOLVER

### Arquivos para deletar (opcional):

- `clear-cache.php` (script temporário)
- `test_css.php` (se existir)

---

## ✅ CHECKLIST

- [ ] Servidor parado e reiniciado
- [ ] Cache limpo
- [ ] Migração SQL executada
- [ ] 3 slides no banco de dados
- [ ] Navegador com cache limpo
- [ ] Admin carrega sem erro

---

## 🎉 RESULTADO ESPERADO

**URL:** http://localhost:8000/admin/hero-slider  
**ou:** http://localhost/epbonssonhos/admin/hero-slider

**Deve mostrar:**
```
┌─────────────────────────────────┐
│ 🎬 Hero Slider   [+ Novo Slide]│
├─────────────────────────────────┤
│ Slides do Hero                  │
│ Arraste para reordenar          │
├─────────────────────────────────┤
│ ≡ [📷] Melhor Futuro... [✏️🗑️] │
│ ≡ [📷] Prepare-se Para... [✏️🗑️]│
│ ≡ [📷] Educação Excelên... [✏️🗑️]│
└─────────────────────────────────┘
```

**SEM ERROS PHP!** ✅

---

**RECOMENDAÇÃO FINAL: USE XAMPP PARA EVITAR PROBLEMAS DE CACHE!** 🚀
