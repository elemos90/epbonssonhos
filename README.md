# Escola Privada Bons Sonhos - Landing Page Escolar

Landing page institucional para a Escola Privada Bons Sonhos, desenvolvida em PHP 8.x + MySQL com arquitetura MVC leve e admin panel completo.

## 📋 Características

- ✅ **Stack Nativo**: PHP 8.x, MySQL, Apache (sem CMS pronto)
- ✅ **MVC Leve**: Arquitetura organizada e escalável
- ✅ **Admin Panel Completo**: Gestão de conteúdos com níveis de acesso
- ✅ **Responsivo**: Mobile-first, modo claro/escuro
- ✅ **SEO Otimizado**: Schema.org, sitemap, meta tags
- ✅ **Performance**: Cache HTTP, lazy loading, WebP
- ✅ **Segurança**: CSRF, prepared statements, HTTPS forçado
- ✅ **Programa Moçambicano**: Alinhado com o currículo nacional

## 🎓 Níveis de Ensino

- **Pré-Escolar** (3-5 anos)
- **EP1** - Ensino Primário 1º Grau (1ª-5ª classe)
- **EP2** - Ensino Primário 2º Grau (6ª-7ª classe)
- **ESG1** - Ensino Secundário Geral 1º Ciclo (8ª-10ª classe)
- **ESG2** - Ensino Secundário Geral 2º Ciclo (11ª-12ª classe)

## 🚀 Instalação Local (XAMPP)

### Requisitos

- PHP >= 8.0
- MySQL >= 5.7 ou MariaDB >= 10.3
- Apache com mod_rewrite

### Passo a Passo

1. **Clone/Download do projeto**
   ```bash
   # Extrair para: C:\xampp\htdocs\epbonssonhos
   ```

2. **Configurar ambiente**
   ```bash
   cp .env.example .env
   ```
   
   Editar `.env` com suas configurações:
   ```env
   APP_URL=http://localhost/epbonssonhos/public
   DB_NAME=epbonssonhos
   DB_USER=root
   DB_PASS=
   ```

3. **Criar banco de dados**
   - Abrir phpMyAdmin: `http://localhost/phpmyadmin`
   - Criar BD: `epbonssonhos` (utf8mb4_unicode_ci)
   - Importar: `database/schema.sql`

4. **Configurar Apache**
   
   Adicionar ao `httpd-vhosts.conf`:
   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/xampp/htdocs/epbonssonhos/public"
       ServerName epbonssonhos.local
       <Directory "C:/xampp/htdocs/epbonssonhos/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   
   Adicionar ao `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1  epbonssonhos.local
   ```

5. **Reiniciar Apache**

6. **Aceder ao site**
   - Frontend: `http://epbonssonhos.local` ou `http://localhost/epbonssonhos/public`
   - Admin: `http://epbonssonhos.local/admin/login`
   
   **Credenciais padrão:**
   - Email: `admin@epbonssonhos.co.mz`
   - Senha: `admin`
   - ⚠️ **IMPORTANTE**: Trocar senha no primeiro login!

## 📦 Migração XAMPP → cPanel (mozdomains.co.mz)

### 1. Preparar Banco de Dados

**No phpMyAdmin local:**
```sql
-- Exportar BD
Databases → epbonssonhos → Export → Go
-- Salvar: epbonssonhos_YYYYMMDD.sql
```

**No cPanel (mozdomains.co.mz):**
1. MySQL® Databases → Create Database
   - Nome: `seudomain_epbs`
   
2. MySQL® Users → Create User
   - Username: `seudomain_epbs`
   - Password: (senha forte)
   - Create User
   
3. Add User to Database
   - User: `seudomain_epbs`
   - Database: `seudomain_epbs`
   - Privileges: ALL PRIVILEGES

4. phpMyAdmin → Import → Choose File: `epbonssonhos_YYYYMMDD.sql`

### 2. Upload de Arquivos

**Via File Manager (recomendado):**
1. File Manager → public_html
2. Upload ZIP do projeto
3. Extract → Delete ZIP

**Via FTP:**
```bash
# Host: ftp.seudominio.co.mz
# User: seu_user_cpanel
# Port: 21
# Upload para: /public_html/
```

### 3. Configurar .env

Editar `public_html/.env`:
```env
APP_ENV=production
APP_URL=https://www.seudominio.co.mz
APP_NAME="Escola Privada Bons Sonhos"

DB_HOST=localhost
DB_PORT=3306
DB_NAME=seudomain_epbs
DB_USER=seudomain_epbs
DB_PASS=SUA_SENHA_AQUI

SMTP_USER=egaslemos@gmail.com
SMTP_PASS=SUA_APP_PASSWORD
```

### 4. Configurar HTTPS

**No cPanel:**
1. SSL/TLS Status → Run AutoSSL
2. Aguardar emissão do certificado
3. Verificar forçamento HTTPS no `.htaccess` (já configurado)

### 5. Ajustar Permissões

```bash
# Via SSH ou File Manager → Permissions
chmod 755 public_html/
chmod 644 public_html/*.php
chmod 755 public_html/storage/
chmod 775 public_html/storage/uploads/
```

### 6. Testes Pós-Deploy

✅ **Checklist:**
- [ ] Homepage carrega corretamente
- [ ] Login admin funciona (`/admin/login`)
- [ ] Formulário de contacto envia
- [ ] Formulário de admissão salva
- [ ] Upload de imagens/documentos funciona
- [ ] WhatsApp abre com mensagem predefinida
- [ ] Calendário iCal gera/download funciona
- [ ] Exportar Quadro de Honra (CSV)
- [ ] Sitemap acessível: `/sitemap.xml`
- [ ] Robots.txt acessível: `/robots.txt`
- [ ] Google Analytics rastreia (se configurado)

### 7. Configurar Google Analytics (GA4)

1. Google Analytics → Criar propriedade
2. Obter ID de medição: `G-XXXXXXXXXX`
3. Adicionar ao `.env`:
   ```env
   GA4_MEASUREMENT_ID=G-XXXXXXXXXX
   ```

## 👥 Perfis de Utilizadores

| Perfil | Permissões |
|--------|-----------|
| **Direção** (Administrador Escolar) | Acesso total: utilizadores, configurações, aprovações |
| **Coordenação** (Editor) | Criar/editar/publicar avisos, eventos, mural, docentes |
| **Secretaria** (Autor-Revisão) | Criar/editar avisos e eventos, submeter para revisão |
| **Docente** (Colaborador) | Submeter notícias/projetos (rascunho) |
| **Encarregado/Aluno** (Leitor) | Acesso a áreas reservadas (opcional) |

## 📊 Estrutura de Tabelas

- `settings` - Configurações da escola
- `users` - Utilizadores do sistema
- `notices` - Avisos/Circulares/Eventos da vitrine
- `events` - Calendário académico
- `honor_board` - Quadro de Honra
- `teachers` - Diretório de docentes
- `courses` - Oferta educativa por nível
- `news` - Notícias/Blog
- `faqs` - Perguntas frequentes
- `admissions` - Pedidos de admissão
- `galleries` - Galerias de infraestrutura
- `audit_logs` - Logs de auditoria

## 🔒 Segurança

- ✅ Senhas com Argon2ID hashing
- ✅ CSRF protection em todos os formulários
- ✅ Prepared statements (PDO)
- ✅ Validação de uploads (tipo/tamanho)
- ✅ Headers HTTP de segurança (HSTS, CSP, etc.)
- ✅ HTTPS forçado em produção
- ✅ Sanitização de inputs
- ✅ Proteção contra SQL injection
- ✅ XSS prevention

## 📱 Funcionalidades

### Frontend
- Vitrine de avisos/circulares com filtros
- Calendário académico (mês/lista) com iCal
- Quadro de Honra com exportação CSV/PDF
- Diretório de docentes
- Oferta educativa por nível
- Formulário de admissão
- Mapa e contactos com WhatsApp
- FAQ dinâmico

### Admin Panel
- Dashboard com estatísticas
- Gestão de avisos (workflow: draft→review→published)
- Gestão de eventos com importação CSV
- Gestão de Quadro de Honra com importação CSV
- Gestão de docentes
- Gestão de utilizadores (apenas Direção)
- Configurações da escola (cores, dados, redes sociais)
- Logs de auditoria
- Notificações por e-mail

## 🎨 Customização

### Cores da Escola

Editar em **Admin → Configurações**:
- Cor Primária: `#2563eb` (azul)
- Cor Secundária: `#f59e0b` (laranja)

Ou direto no `.env`:
```env
PRIMARY_COLOR=#2563eb
SECONDARY_COLOR=#f59e0b
```

### Logo

Substituir arquivo:
```
public/assets/images/logo.png (recomendado: 200x80px, PNG transparente)
```

## 📞 Suporte

**Escola Privada Bons Sonhos**
- 📧 Email: egaslemos@gmail.com
- 📱 WhatsApp: +258 87 912 8683
- 📍 Endereço: Av. Mouzinho de Alburquerque, Bairro de Chaimite, Maputo

## 📄 Licença

Propriedade da Escola Privada Bons Sonhos. Todos os direitos reservados.

---

**Desenvolvido com dedicação para a educação moçambicana** 🇲🇿
