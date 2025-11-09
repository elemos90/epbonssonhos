# Guia Rápido de Instalação

## ⚡ Instalação Local (5 minutos)

### 1. Configurar XAMPP

**Criar BD:**
```
http://localhost/phpmyadmin
→ Nova base de dados: epbonssonhos
→ Cotejamento: utf8mb4_unicode_ci
→ Importar: database/schema.sql
```

**Configurar .env:**
```env
APP_URL=http://localhost/epbonssonhos/public
DB_NAME=epbonssonhos
DB_USER=root
DB_PASS=
```

### 2. Testar

```
Frontend: http://localhost/epbonssonhos/public
Admin: http://localhost/epbonssonhos/public/admin/login

Login: admin@epbonssonhos.co.mz
Senha: admin
```

⚠️ **Trocar senha no primeiro acesso!**

## 🚀 Deploy para cPanel

### Pré-requisitos
- Acesso cPanel (mozdomains.co.mz)
- FTP ou File Manager
- Domínio apontado

### Passo a Passo

**1. Criar BD no cPanel**
```
MySQL Databases → Create Database
Nome: seudomain_epbs

MySQL Users → Create User  
Username: seudomain_epbs
Password: [senha forte]

Add User To Database
Privileges: ALL PRIVILEGES
```

**2. Importar SQL**
```
phpMyAdmin → seudomain_epbs
→ Import → Escolher: database/schema.sql
```

**3. Upload de arquivos**
```
File Manager → public_html
→ Upload (ZIP) → Extract
```

**4. Editar .env**
```env
APP_ENV=production
APP_URL=https://www.seudominio.co.mz
DB_NAME=seudomain_epbs
DB_USER=seudomain_epbs
DB_PASS=SUA_SENHA
```

**5. Ativar SSL**
```
cPanel → SSL/TLS Status
→ Run AutoSSL
```

**6. Ajustar permissões**
```
storage/ → 755
storage/uploads/ → 775
```

## ✅ Checklist Pós-Instalação

- [ ] Homepage carrega
- [ ] Login admin funciona
- [ ] Upload de imagens funciona
- [ ] HTTPS ativo (cadeado verde)
- [ ] WhatsApp abre corretamente
- [ ] Formulários enviam

## 🆘 Problemas Comuns

**500 Internal Server Error**
- Verificar `.htaccess` existe em `/public/`
- Verificar `mod_rewrite` ativado
- Checar permissões (755/644)

**Erro de conexão BD**
- Confirmar credenciais no `.env`
- Verificar nome do BD no cPanel
- Testar conexão no phpMyAdmin

**CSS/JS não carregam**
- Verificar `APP_URL` no `.env`
- Limpar cache do navegador
- Checar permissões da pasta `public/assets/`

## 📞 Suporte

Email: egaslemos@gmail.com  
WhatsApp: +258 87 912 8683
