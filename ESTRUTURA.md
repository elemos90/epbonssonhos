# 📁 Estrutura do Projeto

## Árvore de Diretórios

```
epbonssonhos/
│
├── app/
│   ├── Controllers/           # Controladores
│   │   ├── Admin/            # Admin panel controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── NoticeAdminController.php
│   │   │   ├── SettingsController.php
│   │   │   └── UserAdminController.php
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── NoticeController.php
│   │   ├── EventController.php
│   │   ├── HonorBoardController.php
│   │   ├── CourseController.php
│   │   ├── TeacherController.php
│   │   └── AdmissionController.php
│   │
│   ├── Core/                  # Classes core do framework
│   │   ├── Application.php   # Aplicação principal
│   │   ├── Autoloader.php    # PSR-4 autoloader
│   │   ├── Controller.php    # Controller base
│   │   ├── Database.php      # Singleton database
│   │   ├── Model.php         # Model base
│   │   ├── Router.php        # Sistema de rotas
│   │   └── View.php          # Motor de views
│   │
│   ├── Models/                # Modelos (BD)
│   │   ├── User.php
│   │   ├── Notice.php
│   │   ├── Event.php
│   │   ├── HonorBoard.php
│   │   ├── Teacher.php
│   │   ├── Course.php
│   │   ├── Setting.php
│   │   └── AuditLog.php
│   │
│   ├── Views/                 # Templates
│   │   ├── layouts/
│   │   │   └── main.php      # Layout principal (header/footer)
│   │   ├── home/
│   │   │   └── index.php     # Homepage
│   │   ├── auth/
│   │   │   └── login.php     # Login admin
│   │   ├── admin/
│   │   │   └── dashboard.php # Dashboard admin
│   │   ├── errors/
│   │   │   └── 404.php       # Página 404
│   │   └── sitemap.php       # Sitemap XML
│   │
│   └── Helpers/
│       └── functions.php      # Funções auxiliares globais
│
├── config/                    # Configurações
│   ├── app.php               # Config da aplicação
│   └── database.php          # Config do banco de dados
│
├── database/                  # Banco de dados
│   ├── schema.sql            # Schema completo (CREATE TABLE)
│   └── seeds.sql             # Dados de exemplo
│
├── public/                    # Raiz pública (DocumentRoot)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── main.css      # Estilos frontend
│   │   │   └── admin.css     # Estilos admin
│   │   ├── js/
│   │   │   └── main.js       # JavaScript principal
│   │   └── images/           # Imagens estáticas
│   │       ├── logo.png
│   │       ├── hero-student.png
│   │       └── favicon.png
│   ├── .htaccess             # Rotas amigáveis e segurança
│   ├── index.php             # Entry point
│   ├── index.html            # Redirect para index.php
│   └── robots.txt            # SEO robots
│
├── routes/
│   └── web.php               # Definição de rotas
│
├── storage/                   # Arquivos gerados
│   ├── uploads/              # Uploads (imagens, PDFs)
│   ├── logs/                 # Logs de erros
│   └── cache/                # Cache (se implementado)
│
├── .env                       # Variáveis de ambiente (NÃO commitar)
├── .env.example              # Exemplo de .env
├── .gitignore                # Arquivos ignorados pelo Git
├── .htaccess                 # Redirect para /public/
├── README.md                 # Documentação principal
├── INSTALACAO.md             # Guia de instalação
├── COMO_USAR.md              # Manual do utilizador
├── TESTE.md                  # Checklist de testes
└── ESTRUTURA.md              # Este arquivo
```

## 🗂️ Descrição dos Diretórios

### `/app/`
Contém toda a lógica da aplicação.

- **Controllers**: Recebem requisições, processam lógica e retornam views
- **Core**: Classes fundamentais do framework MVC
- **Models**: Interagem com o banco de dados
- **Views**: Templates HTML/PHP
- **Helpers**: Funções auxiliares reutilizáveis

### `/config/`
Arquivos de configuração separados por contexto.

### `/database/`
Scripts SQL para criação e população do banco.

### `/public/`
**Único diretório acessível via web** (DocumentRoot do Apache).

- **assets**: CSS, JS, imagens
- **index.php**: Front controller que roteia todas as requisições

### `/routes/`
Definição de rotas (mapeamento URL → Controller@method).

### `/storage/`
Arquivos gerados pela aplicação (uploads, logs, cache).  
⚠️ **Permissões**: 755 (pastas) / 644 (arquivos) / 775 (uploads)

## 🔄 Fluxo de Requisição

```
1. Navegador → http://seudominio.co.mz/avisos
2. Apache → .htaccess redireciona para /public/index.php?url=avisos
3. index.php → Carrega config, inicializa Application
4. Application → Carrega rotas de routes/web.php
5. Router → Encontra rota: avisos → NoticeController@index
6. Controller → Chama Model (Notice), processa dados
7. Controller → Renderiza View (notices.index)
8. View → Usa layout (layouts.main), injeta conteúdo
9. HTML final → Enviado ao navegador
```

## 📊 Arquitetura MVC

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │ HTTP Request
       ▼
┌─────────────┐
│   Router    │ ← routes/web.php
└──────┬──────┘
       │ dispatch()
       ▼
┌─────────────┐
│ Controller  │ ← app/Controllers/
│             │   - Valida input
│             │   - Autorização
└──────┬──────┘
       │ chama
       ▼
┌─────────────┐
│    Model    │ ← app/Models/
│             │   - Query BD
│             │   - Lógica negócio
└──────┬──────┘
       │ retorna dados
       ▼
┌─────────────┐
│    View     │ ← app/Views/
│             │   - Renderiza HTML
│             │   - Helpers (e, url, csrf)
└──────┬──────┘
       │ HTML
       ▼
┌─────────────┐
│   Browser   │
└─────────────┘
```

## 🗃️ Banco de Dados - Diagrama ER (Simplificado)

```
┌──────────┐       ┌──────────┐       ┌──────────┐
│  users   │◄─────┐│ notices  │       │  events  │
└──────────┘      ││          │       │          │
     │            ││          │       │          │
     │            │└──────────┘       └──────────┘
     │            │
     │            │ created_by (FK)
     │            │
     ▼            ▼
┌──────────────────────┐
│    audit_logs        │
└──────────────────────┘

┌──────────┐       ┌──────────┐
│ settings │       │ teachers │
└──────────┘       └──────────┘

┌──────────┐       ┌──────────┐
│ courses  │       │   faqs   │
└──────────┘       └──────────┘

┌──────────────┐   ┌──────────────┐
│ honor_board  │   │ admissions   │
└──────────────┘   └──────────────┘
```

## 🔐 Segurança em Camadas

1. **Apache**: .htaccess (HTTPS, headers, bloqueio de arquivos sensíveis)
2. **PHP**: Session security, CSRF tokens, input validation
3. **BD**: Prepared statements, evita SQL injection
4. **Upload**: Validação de tipo/tamanho, nome único
5. **Auth**: Password hashing (Argon2ID), roles/permissions

## 📦 Dependências

**Nativas PHP 8.x:**
- PDO (MySQL)
- Session
- GD/Imagick (manipulação de imagens)
- OpenSSL (hashing)

**Sem dependências externas** (Composer não necessário).

## 🎨 Frontend Stack

- **HTML5**: Semântico, acessível
- **CSS3**: Variáveis CSS, Grid, Flexbox
- **JavaScript (Vanilla)**: Sem frameworks, ES6+
- **Fonts**: Google Fonts (Inter, Poppins)
- **Icons**: SVG inline (Lucide/Feather style)

## 🛠️ Ferramentas Recomendadas

**Desenvolvimento:**
- Editor: VS Code, PHPStorm
- Server: XAMPP, WAMP, Laragon
- DB: phpMyAdmin, MySQL Workbench

**Deploy:**
- FTP: FileZilla
- Git: GitHub, GitLab (opcional)
- Monitor: Google Analytics, Search Console

## 📝 Convenções de Código

**PHP:**
- PSR-4 Autoloading
- PSR-12 Coding Style (parcial)
- CamelCase para classes/métodos
- snake_case para BD

**JavaScript:**
- Strict mode
- camelCase para variáveis/funções
- Comentários JSDoc (opcional)

**CSS:**
- BEM-like naming (opcional)
- Mobile-first
- Variáveis CSS em `:root`

## 🔄 Versionamento

**Git branches sugeridos:**
```
main (produção)
└── develop
    ├── feature/nova-funcionalidade
    ├── fix/correcao-bug
    └── hotfix/urgente
```

**Commits semânticos:**
```
feat: adiciona exportação PDF do Quadro de Honra
fix: corrige validação de email em admissões
docs: atualiza README com instruções de deploy
style: formata código conforme PSR-12
```

---

**Versão da estrutura:** 1.0  
**Última atualização:** Novembro 2024
