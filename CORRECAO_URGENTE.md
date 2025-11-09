# 🔧 CORREÇÃO URGENTE - Links não funcionando

## ✅ Arquivos Corrigidos

1. **`.htaccess` (raiz)** - Desabilitado forçamento HTTPS em localhost
2. **`public/.htaccess`** - Corrigido RewriteBase para desenvolvimento local

## 🚀 Configuração Necessária

### Passo 1: Verificar o arquivo `.env`

Abra o arquivo `.env` na raiz do projeto e **verifique/corrija** a linha:

```env
APP_URL=http://localhost/epbonssonhos/public
```

⚠️ **IMPORTANTE:** A URL DEVE incluir `/public` no final!

### Passo 2: Reiniciar o Apache

Após fazer as alterações, reinicie o servidor Apache no XAMPP:
1. Abra o XAMPP Control Panel
2. Clique em "Stop" no Apache
3. Aguarde alguns segundos
4. Clique em "Start" no Apache

### Passo 3: Testar os Links

Agora você pode acessar:

- **Homepage:** `http://localhost/epbonssonhos/public/`
- **Admin Login:** `http://localhost/epbonssonhos/public/admin/login`
- **Sobre:** `http://localhost/epbonssonhos/public/sobre`
- **Cursos:** `http://localhost/epbonssonhos/public/cursos`
- **Avisos:** `http://localhost/epbonssonhos/public/avisos`
- **Calendário:** `http://localhost/epbonssonhos/public/calendario`
- **Quadro de Honra:** `http://localhost/epbonssonhos/public/quadro-honra`
- **Docentes:** `http://localhost/epbonssonhos/public/docentes`
- **Contactos:** `http://localhost/epbonssonhos/public/contactos`

## 🎯 Alternativa: Configurar VirtualHost (Recomendado)

Se quiser usar URLs mais limpas tipo `http://epbonssonhos.local`, configure um VirtualHost:

### 1. Editar `httpd-vhosts.conf`

Arquivo: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

Adicione no final:

```apache
<VirtualHost *:80>
    ServerName epbonssonhos.local
    DocumentRoot "d:/PROJECTOS IA/ESCOLAS/epbonssonhos/public"
    
    <Directory "d:/PROJECTOS IA/ESCOLAS/epbonssonhos/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog "logs/epbonssonhos-error.log"
    CustomLog "logs/epbonssonhos-access.log" common
</VirtualHost>
```

### 2. Editar arquivo `hosts`

Arquivo: `C:\Windows\System32\drivers\etc\hosts`

Adicione a linha:

```
127.0.0.1  epbonssonhos.local
```

### 3. Atualizar `.env`

```env
APP_URL=http://epbonssonhos.local
```

### 4. Atualizar `.htaccess` (raiz)

```apache
RewriteEngine On

# Redirecionar para public/
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(.*)$ /public/$1 [L]
```

### 5. Atualizar `public/.htaccess`

```apache
RewriteEngine On
RewriteBase /

# Redirecionar tudo para index.php exceto arquivos existentes
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

### 6. Reiniciar Apache

Após configurar, reinicie o Apache e acesse: `http://epbonssonhos.local`

## 🐛 Problemas Comuns

### 1. "404 Not Found"
- Verifique se o `mod_rewrite` está ativado no Apache
- Verifique se o `.htaccess` existe em ambas as pastas (raiz e public)
- Verifique se `AllowOverride All` está habilitado no Apache

### 2. "Internal Server Error"
- Verifique os logs do Apache: `C:\xampp\apache\logs\error.log`
- Pode ser erro de sintaxe no `.htaccess`

### 3. CSS/JS não carregam
- Verifique se a pasta `public/assets` existe
- Limpe o cache do navegador (Ctrl + Shift + Delete)

### 4. Banco de dados não conecta
- Verifique se o MySQL está rodando no XAMPP
- Verifique as credenciais no `.env`:
  ```env
  DB_HOST=localhost
  DB_NAME=epbonssonhos
  DB_USER=root
  DB_PASS=
  ```
- Verifique se o banco `epbonssonhos` foi criado e o `schema.sql` foi importado

## 📞 Suporte

Se os problemas persistirem:
1. Verifique os logs do Apache
2. Teste com `phpinfo()` se o PHP está funcionando
3. Verifique se todas as extensões PHP necessárias estão ativas (PDO, mbstring, etc.)

---

**Data da Correção:** 08/11/2024  
**Status:** ✅ Corrigido
