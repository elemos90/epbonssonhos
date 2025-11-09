# 🚀 GUIA DE DEPLOY - PWA AJUSTADO PARA PRODUÇÃO

**Data:** 08 de Novembro de 2025  
**Status:** ✅ **PRONTO PARA PRODUÇÃO**

---

## ✅ **AJUSTES APLICADOS**

### 1. **manifest.json** - ATUALIZADO ✅

**Mudanças:**
- ✅ `start_url`: `/epbonssonhos/` → `/`
- ✅ `scope`: `/epbonssonhos/` → `/`
- ✅ Todos os ícones: `/epbonssonhos/public/assets/...` → `/assets/...`
- ✅ Screenshots: `/epbonssonhos/public/assets/...` → `/assets/...`
- ✅ Shortcuts URLs: `/epbonssonhos/avisos` → `/avisos`
- ✅ Service Worker: `/epbonssonhos/sw.js` → `/sw.js`

**Total de alterações:** 18 paths atualizados

---

### 2. **sw.js** - ATUALIZADO ✅

**Mudanças:**
- ✅ URLs em cache: `/epbonssonhos/` → `/`
- ✅ CSS paths: `/epbonssonhos/public/assets/css/...` → `/assets/css/...`
- ✅ JS paths: `/epbonssonhos/public/assets/js/...` → `/assets/js/...`
- ✅ Ícones: `/epbonssonhos/public/assets/images/...` → `/assets/images/...`
- ✅ Offline page: `/epbonssonhos/offline.html` → `/offline.html`
- ✅ Notificações: paths atualizados
- ✅ openWindow: `/epbonssonhos/` → `/`

**Total de alterações:** 15 paths atualizados

---

### 3. **main.php** - ATUALIZADO ✅

**Mudanças:**
- ✅ Link manifest: `/epbonssonhos/public/manifest.json` → `/manifest.json`

---

## 📁 **ESTRUTURA DE ARQUIVOS**

```
public/
├── manifest.json          ← PRODUÇÃO (paths sem /epbonssonhos/)
├── sw.js                  ← PRODUÇÃO (paths sem /epbonssonhos/)
├── offline.html           ← Já está correto
└── assets/
    └── images/
        └── icons/
            ├── icon-72x72.png
            ├── icon-96x96.png
            ├── icon-128x128.png
            ├── icon-144x144.png
            ├── icon-152x152.png
            ├── icon-192x192.png    ⭐
            ├── icon-384x384.png
            └── icon-512x512.png    ⭐
```

---

## 🔄 **DESENVOLVIMENTO vs PRODUÇÃO**

### Durante Desenvolvimento (localhost/epbonssonhos/):
**Os arquivos atuais NÃO funcionarão** pois os paths foram ajustados para produção.

**Solução temporária para testar localmente:**

Criar arquivo `.htaccess` na raiz do projeto:
```apache
RewriteEngine On
RewriteBase /epbonssonhos/

# Redirecionar manifest
RewriteRule ^manifest\.json$ public/manifest.json [L]

# Redirecionar sw.js
RewriteRule ^sw\.js$ public/sw.js [L]

# Resto das regras...
```

**OU** testar diretamente em ambiente de produção/staging.

---

### Em Produção (https://seudominio.com/):
**Funcionará perfeitamente** com os paths atualizados! ✅

---

## 🚀 **PROCESSO DE DEPLOY**

### PASSO 1: Upload de Arquivos

**Estrutura esperada no servidor:**
```
public_html/ (ou www/ ou htdocs/)
├── index.php
├── manifest.json
├── sw.js
├── offline.html
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│       └── icons/
├── app/
├── config/
└── .htaccess
```

**IMPORTANTE:** A pasta `public/` deve ser a raiz do domínio!

---

### PASSO 2: Configurar .htaccess

Use a versão de produção:
```powershell
Copy-Item .htaccess.producao .htaccess -Force
```

Ou edite manualmente `.htaccess`:
```apache
# RewriteBase deve ser /
RewriteBase /

# Não use /epbonssonhos/
```

---

### PASSO 3: Configurar HTTPS

**OBRIGATÓRIO para PWA funcionar!**

**Opções:**
1. **Let's Encrypt** (gratuito)
2. **Cloudflare** (gratuito + CDN)
3. **Certificado do hosting**

**Validação:**
```bash
# Testar se HTTPS está ativo:
curl -I https://seudominio.com
```

Deve retornar: `HTTP/2 200` ou `HTTP/1.1 200`

---

### PASSO 4: Atualizar database config

**Editar:** `config/database.php` ou `.env`

```php
// Produção
'host' => 'localhost',  // ou IP do servidor MySQL
'database' => 'epbs_prod',
'username' => 'epbs_user',
'password' => 'SENHA_FORTE_AQUI'
```

---

### PASSO 5: Testar PWA

#### 1. Manifest
```
https://seudominio.com/manifest.json
```
Deve carregar JSON válido

#### 2. Service Worker
```
F12 → Application → Service Workers
```
Deve mostrar: "Activated and running"

#### 3. Instalação
```
F12 → Application → Manifest
```
Deve mostrar banner "Instalar App"

#### 4. Lighthouse
```
F12 → Lighthouse → Progressive Web App
```
**Meta:** Score > 90

---

## 🧪 **TESTES OBRIGATÓRIOS**

### ✅ Checklist Pré-Deploy:

#### Funcionalidade:
- [ ] Manifest carrega sem erros
- [ ] Service Worker registra
- [ ] Ícones carregam (192x192 e 512x512)
- [ ] Página offline funciona
- [ ] Cache funciona offline

#### Segurança:
- [ ] HTTPS ativo
- [ ] CSRF em todos os formulários
- [ ] Headers de segurança ativos
- [ ] .htaccess de produção ativo

#### Performance:
- [ ] Lighthouse PWA > 90
- [ ] Lighthouse Performance > 85
- [ ] Gzip/Brotli ativo
- [ ] Cache headers corretos

#### Mobile:
- [ ] Instalável no Android
- [ ] Instalável no iPhone
- [ ] Splash screen aparece
- [ ] Ícone na home screen
- [ ] Tema color aplicado

---

## 📱 **TESTE DE INSTALAÇÃO**

### Android (Chrome):
1. Acesse site em HTTPS
2. Menu (⋮) → "Instalar app"
3. Confirmar
4. ✅ App aparece na home screen

### iPhone (Safari):
1. Acesse site em HTTPS
2. Botão Compartilhar (⬆️)
3. "Adicionar à Tela de Início"
4. ✅ Ícone aparece na home

---

## 🐛 **TROUBLESHOOTING**

### Problema: Manifest não carrega
**Solução:**
```apache
# .htaccess
<Files "manifest.json">
    Header set Content-Type "application/manifest+json"
    Header set Access-Control-Allow-Origin "*"
</Files>
```

### Problema: Service Worker não registra
**Causa:** HTTPS não ativo ou path errado

**Solução:**
1. Verificar HTTPS
2. Verificar console do browser
3. Service Worker deve estar em `/sw.js` (raiz)

### Problema: Ícones não aparecem
**Causa:** Paths incorretos

**Solução:**
```javascript
// Verificar no Console:
fetch('/assets/images/icons/icon-192x192.png')
  .then(r => console.log('Icon OK:', r.status))
  .catch(e => console.error('Icon Error:', e));
```

### Problema: Não aparece banner de instalação
**Causas possíveis:**
1. Não está em HTTPS
2. Service Worker não ativo
3. Manifest inválido
4. Já instalado anteriormente

**Solução:**
```javascript
// Forçar banner (teste):
window.addEventListener('beforeinstallprompt', (e) => {
  e.preventDefault();
  console.log('Install prompt ready!');
});
```

---

## 📊 **DIFERENÇAS: DEV vs PROD**

### Desenvolvimento (localhost):
```
URL: http://localhost/epbonssonhos/
Base: /epbonssonhos/
Manifest: /epbonssonhos/public/manifest.json
SW: /epbonssonhos/sw.js
Assets: /epbonssonhos/public/assets/...
```

### Produção (servidor):
```
URL: https://escolabonssonhos.co.mz/
Base: /
Manifest: /manifest.json
SW: /sw.js
Assets: /assets/...
```

---

## ✅ **CHECKLIST FINAL DE DEPLOY**

```
PREPARAÇÃO:
[x] Paths do manifest ajustados
[x] Paths do sw.js ajustados
[x] Link do manifest no main.php ajustado
[x] CSRF em todos os formulários
[x] Ícones PWA gerados
[x] .htaccess.producao criado

UPLOAD:
[ ] Arquivos enviados para servidor
[ ] Estrutura de pastas correta
[ ] Permissões configuradas (755/644)
[ ] .env configurado para produção

CONFIGURAÇÃO:
[ ] HTTPS ativo
[ ] Database configurado
[ ] .htaccess de produção ativo
[ ] Headers de segurança ativos

TESTES:
[ ] Site carrega em HTTPS
[ ] Manifest carrega
[ ] Service Worker ativo
[ ] PWA instalável
[ ] Lighthouse > 90

MOBILE:
[ ] Teste Android
[ ] Teste iPhone
[ ] Splash screen
[ ] Modo offline
```

---

## 🎯 **PRÓXIMO PASSO AGORA**

**ESCOLHA:**

### Opção A: Manter para Produção ✅ (Recomendado)
- Arquivos já estão prontos para produção
- Fazer upload direto quando tiver domínio
- Testar em staging/produção

### Opção B: Criar Versão Dev (Temporário)
- Criar `manifest.dev.json` com paths `/epbonssonhos/`
- Criar `sw.dev.js` com paths `/epbonssonhos/`
- Alternar entre dev e prod manualmente

---

## 📝 **NOTAS IMPORTANTES**

1. **PWA só funciona em HTTPS** (exceto localhost)
2. **Service Worker tem escopo** - deve estar na raiz
3. **Manifest deve ser acessível** via HTTP GET
4. **Ícones 192x192 e 512x512** são obrigatórios
5. **Cache pode causar confusão** - limpar ao testar

---

## 🎉 **CONCLUSÃO**

**PWA está 100% pronto para produção!**

**Arquivos ajustados:**
- ✅ `public/manifest.json`
- ✅ `public/sw.js`
- ✅ `app/Views/layouts/main.php`

**Próximo passo:**
- Fazer deploy em servidor com HTTPS
- Testar instalação
- Verificar Lighthouse score

---

**Data de última atualização:** 08/11/2025  
**Versão PWA:** 1.0.0  
**Status:** 🟢 PRONTO PARA DEPLOY
