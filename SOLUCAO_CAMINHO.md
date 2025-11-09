# 🔧 SOLUÇÃO: Caminho do Projeto Incorreto

## ❌ Problema Identificado

O Apache está procurando os arquivos em:
```
C:\xampp\htdocs\epbonssonhos\
```

Mas o projeto está localizado em:
```
d:\PROJECTOS IA\ESCOLAS\epbonssonhos\
```

## ✅ SOLUÇÃO 1: Mover o Projeto (Mais Simples)

### Opção A: Mover para C:\xampp\htdocs\

1. **Copie** a pasta do projeto:
   - De: `d:\PROJECTOS IA\ESCOLAS\epbonssonhos\`
   - Para: `C:\xampp\htdocs\epbonssonhos\`

2. **Reinicie o Apache** no XAMPP

3. **Acesse:** `http://localhost/epbonssonhos/public/`

---

## ✅ SOLUÇÃO 2: Configurar VirtualHost (Recomendado)

Se quiser manter o projeto em `d:\PROJECTOS IA\ESCOLAS\`, configure um VirtualHost:

### Passo 1: Habilitar vhosts no Apache

Arquivo: `C:\xampp\apache\conf\httpd.conf`

Procure e **descomente** (remova o `#`) a linha:
```apache
Include conf/extra/httpd-vhosts.conf
```

### Passo 2: Configurar o VirtualHost

Arquivo: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

**Adicione no final do arquivo:**

```apache
# VirtualHost para Escola Privada Bons Sonhos
<VirtualHost *:80>
    ServerName epbonssonhos.local
    ServerAlias www.epbonssonhos.local
    DocumentRoot "d:/PROJECTOS IA/ESCOLAS/epbonssonhos/public"
    
    <Directory "d:/PROJECTOS IA/ESCOLAS/epbonssonhos/public">
        Options Indexes FollowSymLinks Includes
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog "logs/epbonssonhos-error.log"
    CustomLog "logs/epbonssonhos-access.log" common
</VirtualHost>

# Manter localhost padrão
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
    
    <Directory "C:/xampp/htdocs">
        Options Indexes FollowSymLinks Includes
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Passo 3: Editar o arquivo HOSTS

Arquivo: `C:\Windows\System32\drivers\etc\hosts`

**Abra como Administrador** e adicione:

```
127.0.0.1  epbonssonhos.local
127.0.0.1  www.epbonssonhos.local
```

### Passo 4: Atualizar .env

Arquivo: `d:\PROJECTOS IA\ESCOLAS\epbonssonhos\.env`

```env
APP_URL=http://epbonssonhos.local
```

### Passo 5: Atualizar .htaccess

**Arquivo raiz:** `d:\PROJECTOS IA\ESCOLAS\epbonssonhos\.htaccess`

```apache
RewriteEngine On

# Redirecionar para public/
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(.*)$ /public/$1 [L]
```

**Arquivo public:** `d:\PROJECTOS IA\ESCOLAS\epbonssonhos\public\.htaccess`

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirecionar tudo para index.php exceto arquivos existentes
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

### Passo 6: Reiniciar Apache

1. Abra XAMPP Control Panel
2. Clique em **Stop** no Apache
3. Aguarde alguns segundos
4. Clique em **Start** no Apache
5. Verifique se aparece "Apache started [Port 80]"

### Passo 7: Testar

Acesse: `http://epbonssonhos.local`

---

## 🚀 SOLUÇÃO 3: Criar Symbolic Link (Avançado)

Se não quiser mover ou configurar VirtualHost:

### No PowerShell como Administrador:

```powershell
# Criar link simbólico
New-Item -ItemType SymbolicLink -Path "C:\xampp\htdocs\epbonssonhos" -Target "d:\PROJECTOS IA\ESCOLAS\epbonssonhos"
```

Depois acesse: `http://localhost/epbonssonhos/public/`

---

## ✅ Recomendação

**Use a SOLUÇÃO 2 (VirtualHost)** porque:
- ✅ Mantém o projeto na pasta atual
- ✅ URLs mais limpas (sem `/public/`)
- ✅ Simula ambiente de produção
- ✅ Pode ter múltiplos projetos
- ✅ Cada projeto tem seu próprio domínio local

---

## 🐛 Verificar se Funcionou

Depois de aplicar a solução, teste:

1. **Homepage:** `http://epbonssonhos.local` (ou `http://localhost/epbonssonhos/public/`)
2. **Sobre:** `http://epbonssonhos.local/sobre`
3. **Cursos:** `http://epbonssonhos.local/cursos`
4. **Admin:** `http://epbonssonhos.local/admin/login`

Se ainda tiver erros, verifique:
- Logs do Apache: `C:\xampp\apache\logs\error.log`
- Se o banco de dados foi importado: `epbonssonhos` deve existir no phpMyAdmin
- Se a extensão `mod_rewrite` está ativa no Apache

---

**Última Atualização:** 08/11/2024
