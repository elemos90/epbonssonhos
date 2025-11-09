# Correção do Login do Administrador

## Problema Identificado

O usuário admin não conseguia fazer login com as credenciais padrão:
- **Email:** admin@epbonssonhos.co.mz
- **Senha:** admin

## Causa

O hash da senha armazenado no banco de dados (no arquivo `database/schema.sql`) estava incorreto ou não era compatível com a instalação PHP atual. O hash Argon2ID pode variar entre diferentes versões e configurações do PHP.

## Solução Aplicada

1. **Criado script `fix_admin.php`**: Script que gera um novo hash válido para a senha "admin" usando a função `password_hash()` do PHP com algoritmo `PASSWORD_ARGON2ID`.

2. **Atualizada a senha no banco de dados**: A senha do usuário admin foi atualizada com um hash válido gerado pelo PHP atual.

3. **Atualizado o schema.sql**: Adicionada uma nota explicando que após importar o schema, o script `fix_admin.php` deve ser executado para gerar um hash válido.

## Como Usar

### Se o banco de dados já foi importado:

Execute o script `fix_admin.php` para corrigir a senha:

```bash
php fix_admin.php
```

### Se você está importando o banco pela primeira vez:

1. Importe o schema:
   ```bash
   mysql -u root epbonssonhos < database/schema.sql
   mysql -u root epbonssonhos < database/seeds.sql
   ```

2. Execute o script de correção:
   ```bash
   php fix_admin.php
   ```

## Credenciais de Acesso

Após executar o script `fix_admin.php`, você poderá acessar o sistema com:

- **URL:** http://localhost:8000/admin/login
- **Email:** admin@epbonssonhos.co.mz
- **Senha:** admin

**Importante:** No primeiro login, o sistema solicitará que você altere a senha padrão (flag `force_password_change = 1`).

## Arquivos Criados

- `fix_admin.php` - Script para corrigir a senha do admin
- `generate_hash.php` - Script auxiliar para gerar hashes (pode ser removido após uso)
- `fix_admin_password.sql` - Script SQL alternativo (pode ser removido após uso)

## Observação Técnica

O hash Argon2ID é considerado mais seguro que bcrypt, mas pode ter incompatibilidades entre diferentes ambientes. Este script garante que o hash seja gerado no mesmo ambiente onde será validado, eliminando problemas de compatibilidade.
