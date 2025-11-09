# 🔧 Correção de Configuração - Passo a Passo

## ✅ Já Foi Feito
- ✔️ Desativado forçamento HTTPS no `.htaccess`
- ✔️ Criado arquivo `.env`
- ✔️ Ajustado `RewriteBase` no `.htaccess`

---

## 📝 PASSO 1: Editar o arquivo .env

Abra o arquivo `.env` na raiz do projeto e **corrija a linha 6**:

### ❌ ANTES:
```env
APP_URL=http://localhost/epbonssonhos
```

### ✅ DEPOIS:
```env
APP_URL=http://localhost/epbonssonhos/public
```

**IMPORTANTE:** Adicione `/public` no final da URL!

---

## 📊 PASSO 2: Criar o Banco de Dados

1. Abra o **phpMyAdmin**: http://localhost/phpmyadmin

2. Clique em **"Novo"** no painel esquerdo

3. Preencha:
   - **Nome do banco:** `epbonssonhos`
   - **Codificação:** `utf8mb4_unicode_ci`

4. Clique em **"Criar"**

---

## 📥 PASSO 3: Importar Schema do Banco

1. No phpMyAdmin, **selecione o banco** `epbonssonhos` (no painel esquerdo)

2. Clique na aba **"Importar"**

3. Clique em **"Escolher arquivo"** e selecione:
   ```
   C:\xampp\htdocs\epbonssonhos\database\schema.sql
   ```

4. Clique em **"Executar"** (botão no final da página)

5. Aguarde a mensagem de sucesso ✅

---

## 🧹 PASSO 4: Limpar Cache do Navegador

O navegador pode ter cacheado o redirecionamento HTTPS incorreto.

### Opção 1: Janela Anônima (Mais Rápido)
- Pressione `Ctrl + Shift + N` (Chrome) ou `Ctrl + Shift + P` (Firefox)
- Acesse: http://localhost/epbonssonhos/public/

### Opção 2: Limpar Cache
1. Pressione `Ctrl + Shift + Delete`
2. Marque **"Imagens e arquivos em cache"**
3. Selecione **"Última hora"**
4. Clique em **"Limpar dados"**

---

## 🚀 PASSO 5: Testar o Site

Acesse no navegador:
```
http://localhost/epbonssonhos/public/
```

Ou crie um Virtual Host para usar:
```
http://epbonssonhos.local
```

---

## 🔐 PASSO 6: Fazer Login no Admin

Depois que o site estiver funcionando:

1. Acesse: http://localhost/epbonssonhos/public/admin/login

2. Use as credenciais padrão:
   - **Email:** `admin@epbonssonhos.co.mz`
   - **Senha:** `admin`

3. ⚠️ **IMPORTANTE:** Troque a senha imediatamente!

---

## 🆘 Problemas Comuns

### ❌ CSS não carrega / Página sem estilo
**Causa:** URL incorreta no `.env`  
**Solução:** Certifique-se que o `APP_URL` termina com `/public`

### ❌ Erro: "Table doesn't exist"
**Causa:** Banco de dados não criado ou schema não importado  
**Solução:** Repita os PASSOS 2 e 3

### ❌ Erro: "Access denied for user"
**Causa:** Credenciais do banco incorretas  
**Solução:** Verifique no `.env`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
```
(deixe `DB_PASS` vazio se não tiver senha no root do MySQL)

### ❌ Erro 404 em todas as páginas
**Causa:** mod_rewrite não está ativo  
**Solução:** Ative no Apache:
1. Abra: `C:\xampp\apache\conf\httpd.conf`
2. Procure: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Remova o `#` do início
4. Reinicie o Apache

---

## 📞 Suporte

Se ainda tiver problemas, verifique:
1. ✅ Apache está rodando?
2. ✅ MySQL está rodando?
3. ✅ O arquivo `.env` foi editado?
4. ✅ O banco foi criado e o schema importado?
5. ✅ O cache do navegador foi limpo?

---

**Desenvolvido para Escola Privada Bons Sonhos** 🇲🇿
