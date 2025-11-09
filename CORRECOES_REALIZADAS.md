# Correções Realizadas - Sistema EP Bons Sonhos

## Data: 08/11/2025

### 1. ✅ Problema de Login do Admin

**Problema:** Usuário admin não conseguia fazer login com credenciais padrão.

**Causa:** Hash da senha no banco de dados estava incorreto ou incompatível com a versão PHP.

**Solução:**
- Criado script `fix_admin.php` que gera hash válido para senha "admin"
- Atualizada senha do admin no banco de dados
- Atualizado `database/schema.sql` com nota sobre executar o script

**Credenciais de acesso:**
- Email: `admin@epbonssonhos.co.mz`
- Senha: `admin`

---

### 2. ✅ View de Alteração de Senha Não Encontrada

**Problema:** Após login, sistema redirecionava para página de alteração de senha que não existia.

**Solução:**
- Criada view `app/Views/auth/change-password.php`
- Implementado formulário completo com validação client-side
- Adicionadas mensagens de erro e sucesso

---

### 3. ✅ Configuração Apache/XAMPP

**Problema:** Sistema não funcionava corretamente com Apache do XAMPP.

**Solução:**
- Corrigido `.htaccess` na raiz do projeto
- Corrigido `.htaccess` em `public/`
- Ajustado `RewriteBase` para `/epbonssonhos/`
- Criado `index.php` na raiz para redirecionar para `public/`

---

### 4. ✅ CSS Não Carregando (Assets)

**Problema:** Arquivos CSS e JS não carregavam corretamente.

**Solução:**
- Corrigido helper `asset()` em `app/Core/View.php` para detectar ambiente
- Suporte para ambos os modos:
  - Servidor PHP embutido: `/assets/`
  - Apache XAMPP: `/epbonssonhos/public/assets/`

---

### 5. ✅ Layout Admin Não Aplicado

**Problema:** Páginas administrativas apareciam sem CSS/layout.

**Solução:**
- Corrigido `app/Core/View.php` linha 112
- Views com prefixo `admin.*` agora usam `layouts.admin` automaticamente
- Adicionada variável `$currentRoute` para menus ativos

---

### 6. ✅ Views Administrativas Faltando

**Problema:** URLs administrativas geravam erro 500 por falta de views.

**Solução:**
- Criada estrutura de pastas `app/Views/admin/`
- Criadas views:
  - `admin/notices/index.php` - Listagem de avisos (funcional)
  - `admin/events/index.php` - Placeholder
  - `admin/honor/index.php` - Placeholder
  - `admin/teachers/index.php` - Placeholder

---

## Como Usar o Sistema

### Opção 1: Servidor PHP Embutido (Recomendado)

```bash
cd c:\xampp\htdocs\epbonssonhos
php -S localhost:8000 -t public
```

**URL de acesso:** http://localhost:8000

### Opção 2: Apache XAMPP

**URL de acesso:** http://localhost/epbonssonhos

### Fazer Login no Admin

1. Acesse: `/admin/login`
2. Email: `admin@epbonssonhos.co.mz`
3. Senha: `admin`
4. No primeiro acesso, será solicitado alterar a senha padrão

---

## Arquivos Criados/Modificados

### Criados:
- `fix_admin.php` - Script para corrigir senha do admin
- `app/Views/auth/change-password.php` - View de alteração de senha
- `app/Views/admin/notices/index.php` - Listagem de avisos
- `app/Views/admin/events/index.php` - Placeholder eventos
- `app/Views/admin/honor/index.php` - Placeholder quadro de honra
- `app/Views/admin/teachers/index.php` - Placeholder docentes
- `public/debug.php` - Script de diagnóstico (pode ser removido)
- `CORRECAO_LOGIN_ADMIN.md` - Documentação do problema de login

### Modificados:
- `.htaccess` (raiz) - Configuração Apache
- `public/.htaccess` - Configuração Apache
- `app/Core/View.php` - Helpers asset() e url(), layout admin
- `app/Core/Controller.php` - Helper url()
- `database/schema.sql` - Nota sobre script fix_admin.php

---

## Próximos Passos

### Views a Criar:
1. `admin/notices/create.php` - Formulário criar aviso
2. `admin/notices/edit.php` - Formulário editar aviso
3. `admin/events/create.php` - Formulário criar evento
4. `admin/events/edit.php` - Formulário editar evento
5. Views para outros módulos (honor, teachers, users, settings, logs)

### Funcionalidades a Implementar:
- Upload de imagens/anexos
- Editor WYSIWYG para conteúdo HTML
- Filtros e busca nas listagens
- Paginação
- Exportação de dados

---

## Status Atual

✅ **Sistema Funcional**
- Login admin funcionando
- Dashboard carregando
- Layout admin aplicado
- Menu de navegação funcionando
- Listagem de avisos funcionando

⚠️ **Pendente**
- Formulários de criar/editar avisos
- Implementação completa dos outros módulos
- Upload de arquivos
- Editor de conteúdo rico

---

## Comandos Úteis

### Reiniciar servidor PHP embutido:
```bash
# Parar processos PHP
Get-Process php | Stop-Process -Force

# Iniciar servidor
php -S localhost:8000 -t public
```

### Corrigir senha do admin:
```bash
php fix_admin.php
```

### Verificar estrutura:
```bash
php public/debug.php
```

---

## Suporte

Para problemas adicionais:
1. Verificar logs de erro do PHP
2. Verificar console do navegador (F12)
3. Executar `debug.php` para diagnóstico
4. Verificar permissões de pastas (storage, uploads)
