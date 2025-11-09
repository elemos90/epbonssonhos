# 🚀 CHECKLIST PRÉ-DEPLOY - Escola Privada Bons Sonhos

## 📋 AJUSTES NECESSÁRIOS ANTES DA PRODUÇÃO

---

## 🔒 1. SEGURANÇA (CRÍTICO)

### 1.1 Proteção de Arquivos Sensíveis

**Criar `.htaccess` na raiz:**
```apache
# Bloquear acesso a arquivos sensíveis
<FilesMatch "\.(env|sql|log|md|gitignore)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Bloquear diretórios
RedirectMatch 403 /\.git
RedirectMatch 403 /database/
RedirectMatch 403 /config/
```

**Status:** ❌ Não implementado

---

### 1.2 Configuração de Ambiente

**Criar `config/.env` para produção:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://epbonssonhos.co.mz

DB_HOST=localhost
DB_NAME=epbonssonhos_prod
DB_USER=epbs_user
DB_PASS=SENHA_FORTE_AQUI

# Logs
LOG_LEVEL=error
LOG_FILE=/var/log/epbs/app.log

# Session
SESSION_LIFETIME=7200
SESSION_SECURE=true
SESSION_HTTPONLY=true

# CSRF
CSRF_TOKEN_LENGTH=32
```

**Status:** ❌ Não implementado

---

### 1.3 SQL Injection Prevention

**Verificar uso de prepared statements:**
```php
// ❌ EVITAR:
$query = "SELECT * FROM users WHERE id = $id";

// ✅ USAR:
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
```

**Status:** ⚠️ Verificar todos os models

---

### 1.4 XSS Protection

**Função de escape HTML:**
```php
// Criar em app/Helpers/Security.php
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
```

**Status:** ✅ Já existe no layout (usar em todas as views)

---

### 1.5 CSRF Protection

**Implementar tokens CSRF:**
```php
// Em formulários:
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

// Validação:
if (!csrf_verify($_POST['csrf_token'])) {
    die('Token inválido');
}
```

**Status:** ❌ Não implementado

---

### 1.6 Headers de Segurança

**Adicionar ao `.htaccess` ou PHP:**
```apache
# Security Headers
Header set X-Frame-Options "SAMEORIGIN"
Header set X-Content-Type-Options "nosniff"
Header set X-XSS-Protection "1; mode=block"
Header set Referrer-Policy "strict-origin-when-cross-origin"
Header set Permissions-Policy "geolocation=(), microphone=(), camera=()"

# HTTPS Redirect (produção)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

**Status:** ❌ Não implementado

---

## ⚡ 2. PERFORMANCE

### 2.1 Minificação de CSS/JS

**Criar versões minificadas:**
```bash
# CSS
npx cssnano public/assets/css/main.css public/assets/css/main.min.css

# JS
npx terser public/assets/js/main.js -o public/assets/js/main.min.js
```

**Ou usar PHP Minifier:**
```php
// app/Helpers/Minifier.php
class Minifier {
    public static function css($file) {
        $css = file_get_contents($file);
        // Remove comentários
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        // Remove espaços
        $css = str_replace(["\r\n", "\r", "\n", "\t", '  '], '', $css);
        return $css;
    }
}
```

**Status:** ❌ Não implementado

---

### 2.2 Compressão Gzip

**Adicionar ao `.htaccess`:**
```apache
# Enable Gzip Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>
```

**Status:** ❌ Não implementado

---

### 2.3 Cache de Navegador

**Configurar cache headers:**
```apache
# Browser Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType text/javascript "access plus 1 month"
</IfModule>
```

**Status:** ❌ Não implementado

---

### 2.4 Lazy Loading de Imagens

**Adicionar loading="lazy":**
```php
// Em todas as imagens:
<img src="..." alt="..." loading="lazy">
```

**Status:** ⚠️ Verificar todas as views

---

### 2.5 Otimização de Imagens

**Comprimir todas as imagens:**
```bash
# Usando TinyPNG ou ImageMagick
mogrify -quality 80 -resize 1920x1080\> public/assets/images/*.jpg
mogrify -quality 80 public/assets/images/*.png
```

**Status:** ❌ Não implementado

---

### 2.6 Database Indexing

**Adicionar índices:**
```sql
-- Em tabelas principais
ALTER TABLE hero_slides ADD INDEX idx_position (position);
ALTER TABLE hero_slides ADD INDEX idx_active (is_active);
ALTER TABLE events ADD INDEX idx_date (event_date);
ALTER TABLE notices ADD INDEX idx_published (published_at);
```

**Status:** ❌ Não implementado

---

## 🔍 3. SEO

### 3.1 Meta Tags Dinâmicas

**Garantir em todas as páginas:**
```php
<title><?= $pageTitle ?> - EPBS</title>
<meta name="description" content="<?= $pageDescription ?>">
<meta name="keywords" content="<?= $pageKeywords ?>">
<link rel="canonical" href="<?= $canonicalUrl ?>">
```

**Status:** ⚠️ Implementar em todas as páginas

---

### 3.2 Sitemap XML

**Criar `public/sitemap.xml`:**
```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://epbonssonhos.co.mz/</loc>
        <lastmod>2025-11-08</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>https://epbonssonhos.co.mz/avisos</loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    <!-- ... -->
</urlset>
```

**Status:** ❌ Não implementado

---

### 3.3 Robots.txt

**Criar `public/robots.txt`:**
```
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /api/
Disallow: /vendor/

Sitemap: https://epbonssonhos.co.mz/sitemap.xml
```

**Status:** ❌ Não implementado

---

### 3.4 Schema.org Markup

**Adicionar JSON-LD:**
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "Escola Privada Bons Sonhos",
  "url": "https://epbonssonhos.co.mz",
  "logo": "https://epbonssonhos.co.mz/assets/images/logo.png",
  "description": "Educação de qualidade em Maputo",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Maputo",
    "addressCountry": "MZ"
  }
}
</script>
```

**Status:** ❌ Não implementado

---

### 3.5 Open Graph Completo

**Verificar todas as páginas:**
```html
<meta property="og:title" content="...">
<meta property="og:description" content="...">
<meta property="og:image" content="...">
<meta property="og:url" content="...">
<meta property="og:type" content="website">
```

**Status:** ✅ Parcialmente (falta páginas internas)

---

## ♿ 4. ACESSIBILIDADE

### 4.1 Alt Text em Imagens

**Verificar todas as imagens:**
```php
// ❌ Evitar:
<img src="logo.png">

// ✅ Usar:
<img src="logo.png" alt="Logo Escola Privada Bons Sonhos">
```

**Status:** ⚠️ Verificar todas as views

---

### 4.2 ARIA Labels

**Adicionar em elementos interativos:**
```html
<button aria-label="Abrir menu de navegação">☰</button>
<nav aria-label="Navegação principal">...</nav>
<main aria-label="Conteúdo principal">...</main>
```

**Status:** ⚠️ Parcialmente implementado

---

### 4.3 Contraste de Cores

**Verificar WCAG 2.1 AA:**
- Texto normal: 4.5:1
- Texto grande: 3:1

**Ferramenta:** https://webaim.org/resources/contrastchecker/

**Status:** ⚠️ Verificar

---

### 4.4 Navegação por Teclado

**Testar:**
- Tab entre elementos
- Enter para ativar
- Esc para fechar modals

**Status:** ⚠️ Testar

---

## 📱 5. RESPONSIVIDADE

### 5.1 Testar em Dispositivos Reais

**Checklist:**
- [ ] iPhone SE (375px)
- [ ] iPhone 12 (390px)
- [ ] Samsung Galaxy (360px)
- [ ] iPad (768px)
- [ ] Desktop (1920px)

**Status:** ⚠️ Testar

---

### 5.2 Breakpoints Consistentes

**Verificar CSS:**
```css
/* Padrão atual */
@media (max-width: 768px) { }
@media (max-width: 480px) { }
```

**Status:** ✅ Implementado

---

### 5.3 Touch Targets

**Mínimo 44x44px:**
```css
button, a, .clickable {
    min-width: 44px;
    min-height: 44px;
}
```

**Status:** ⚠️ Verificar

---

## 🗄️ 6. DATABASE

### 6.1 Backup Automático

**Criar script `scripts/backup.php`:**
```php
<?php
$date = date('Y-m-d_H-i-s');
$filename = "backup_$date.sql";

exec("mysqldump -u user -p'password' database > backups/$filename");

// Manter apenas últimos 30 dias
$files = glob('backups/*.sql');
foreach ($files as $file) {
    if (filemtime($file) < time() - (30 * 24 * 60 * 60)) {
        unlink($file);
    }
}
```

**Status:** ❌ Não implementado

---

### 6.2 Migrations Documentation

**Documentar estrutura:**
```sql
-- Criar arquivo: database/schema.sql
-- Com todas as tabelas atuais
```

**Status:** ⚠️ Parcial

---

### 6.3 Seeds para Dados Iniciais

**Criar `database/seeds/initial_data.sql`:**
```sql
-- Configurações padrão
INSERT INTO settings (key, value) VALUES
('school_name', 'Escola Privada Bons Sonhos'),
('school_email', 'info@epbonssonhos.co.mz');
```

**Status:** ❌ Não implementado

---

## 📊 7. ANALYTICS & MONITORING

### 7.1 Google Analytics

**Adicionar no layout:**
```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

**Status:** ❌ Não implementado

---

### 7.2 Error Logging

**Configurar logs:**
```php
// config/logging.php
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/epbs/php-errors.log');

// Em produção:
ini_set('display_errors', 0);
```

**Status:** ❌ Não implementado

---

### 7.3 Uptime Monitoring

**Serviços recomendados:**
- UptimeRobot (grátis)
- Pingdom
- StatusCake

**Status:** ❌ Configurar após deploy

---

## 🧪 8. TESTES

### 8.1 Lighthouse Audit

**Metas mínimas:**
- Performance: > 90
- Accessibility: > 90
- Best Practices: > 90
- SEO: > 90
- PWA: > 90

**Status:** ❌ Executar e corrigir

---

### 8.2 Cross-Browser Testing

**Navegadores:**
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Mobile browsers

**Status:** ⚠️ Testar

---

### 8.3 Validação HTML/CSS

**Ferramentas:**
- https://validator.w3.org/
- https://jigsaw.w3.org/css-validator/

**Status:** ❌ Validar

---

### 8.4 Testes de Formulários

**Verificar:**
- [ ] Validação client-side
- [ ] Validação server-side
- [ ] Mensagens de erro
- [ ] Mensagens de sucesso
- [ ] Proteção CSRF

**Status:** ⚠️ Testar todos

---

## 📧 9. EMAIL

### 9.1 Configuração SMTP

**Criar `config/mail.php`:**
```php
return [
    'driver' => 'smtp',
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    'username' => 'noreply@epbonssonhos.co.mz',
    'password' => 'senha',
    'from' => [
        'address' => 'noreply@epbonssonhos.co.mz',
        'name' => 'Escola Privada Bons Sonhos'
    ]
];
```

**Status:** ❌ Não implementado

---

### 9.2 Templates de Email

**Criar templates:**
- Confirmação de inscrição
- Reset de senha
- Notificações de avisos
- Relatórios

**Status:** ❌ Não implementado

---

## 🔧 10. CONFIGURAÇÃO PRODUÇÃO

### 10.1 Variáveis de Ambiente

**Diferenciar dev vs prod:**
```php
// config/app.php
$env = getenv('APP_ENV') ?: 'development';

if ($env === 'production') {
    define('DEBUG', false);
    define('CACHE_ENABLED', true);
} else {
    define('DEBUG', true);
    define('CACHE_ENABLED', false);
}
```

**Status:** ❌ Não implementado

---

### 10.2 Versioning de Assets

**Cache busting:**
```php
// Helper function
function asset_version($file) {
    $path = PUBLIC_PATH . '/assets/' . $file;
    $version = filemtime($path);
    return "/assets/$file?v=$version";
}

// Uso:
<link rel="stylesheet" href="<?= asset_version('css/main.css') ?>">
```

**Status:** ❌ Não implementado

---

### 10.3 Error Pages Customizadas

**Criar:**
- `public/404.html`
- `public/500.html`
- `public/503.html`

```apache
# .htaccess
ErrorDocument 404 /404.html
ErrorDocument 500 /500.html
ErrorDocument 503 /503.html
```

**Status:** ❌ Não implementado

---

## 📝 11. DOCUMENTAÇÃO

### 11.1 README.md Atualizado

**Incluir:**
- Descrição do projeto
- Requisitos
- Instalação
- Configuração
- Deploy

**Status:** ⚠️ Atualizar

---

### 11.2 API Documentation

**Se houver API pública:**
- Endpoints
- Parâmetros
- Respostas
- Exemplos

**Status:** ❌ Criar se necessário

---

### 11.3 Changelog

**Manter histórico de versões:**
```markdown
# Changelog

## [1.0.0] - 2025-11-08
### Added
- Hero slider dinâmico
- PWA com geração automática de ícones
- Calendário de eventos
```

**Status:** ❌ Criar

---

## 🛡️ 12. COMPLIANCE

### 12.1 GDPR/LGPD

**Política de Privacidade:**
- Coleta de dados
- Uso de cookies
- Direitos do usuário

**Status:** ❌ Criar página

---

### 12.2 Termos de Uso

**Criar página:**
- Uso do site
- Propriedade intelectual
- Limitações

**Status:** ❌ Criar página

---

### 12.3 Cookie Consent

**Banner de cookies:**
```html
<div id="cookie-banner">
    <p>Usamos cookies para melhorar sua experiência.</p>
    <button onclick="acceptCookies()">Aceitar</button>
</div>
```

**Status:** ❌ Não implementado

---

## 📋 RESUMO DE PRIORIDADES

### 🔴 CRÍTICO (Fazer Agora)
1. ✅ Gerar ícones PWA automaticamente (FEITO)
2. ❌ Implementar proteção CSRF
3. ❌ Configurar headers de segurança
4. ❌ Criar `.htaccess` de proteção
5. ❌ Configurar `.env` para produção
6. ❌ Minificar CSS/JS
7. ❌ Otimizar imagens
8. ❌ Criar sitemap.xml e robots.txt

### 🟡 IMPORTANTE (Fazer Esta Semana)
9. ❌ Implementar cache de navegador
10. ❌ Adicionar lazy loading
11. ❌ Criar error pages customizadas
12. ❌ Testar Lighthouse (> 90 em tudo)
13. ❌ Validar HTML/CSS
14. ❌ Adicionar Schema.org
15. ❌ Configurar backup automático

### 🟢 DESEJÁVEL (Fazer Antes do Deploy)
16. ❌ Google Analytics
17. ❌ Política de Privacidade
18. ❌ Cookie consent
19. ❌ Email templates
20. ❌ Cross-browser testing

---

## ⏱️ ESTIMATIVA DE TEMPO

| Tarefa | Tempo | Prioridade |
|--------|-------|------------|
| Segurança | 4h | 🔴 Crítico |
| Performance | 3h | 🔴 Crítico |
| SEO | 2h | 🟡 Importante |
| Acessibilidade | 2h | 🟡 Importante |
| Testes | 3h | 🟡 Importante |
| Documentação | 1h | 🟢 Desejável |
| **TOTAL** | **15h** | |

---

## 🎯 PLANO DE AÇÃO

### Semana 1 (8-15 Nov)
- [ ] Segurança (CSRF, headers, .htaccess)
- [ ] Performance (minify, compress, optimize)
- [ ] SEO básico (sitemap, robots, meta tags)

### Semana 2 (16-22 Nov)
- [ ] Testes Lighthouse e correções
- [ ] Acessibilidade
- [ ] Error pages
- [ ] Backup system

### Semana 3 (23-30 Nov)
- [ ] Analytics
- [ ] Compliance (GDPR/LGPD)
- [ ] Documentação final
- [ ] Deploy para produção

---

**PRÓXIMO PASSO:** Escolha qual categoria quer implementar primeiro! 🚀
