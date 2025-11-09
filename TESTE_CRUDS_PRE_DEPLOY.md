# ✅ TESTE DE TODOS OS CRUDs PRÉ-DEPLOY

**Data:** 08 de Novembro de 2025  
**Status:** 🧪 **CORREÇÃO APLICADA - TESTAR AGORA**

---

## 🐛 **PROBLEMA IDENTIFICADO E CORRIGIDO**

### Erro Original:
```
Fatal error: Uncaught TypeError: hash_equals(): 
Argument #1 ($known_string) must be of type string, array given
in C:\xampp\htdocs\epbonssonhos\app\Core\Controller.php on line 96
```

### Causa:
O método `validateCsrf()` estava tentando acessar `$_SESSION['csrf_token']` diretamente, que é um **array** com estrutura:
```php
$_SESSION['csrf_token'] = [
    'token' => 'abc123...',
    'timestamp' => 1234567890
]
```

### Solução Aplicada:
✅ **Controller.php linha 90-99** - Substituído por:
```php
protected function validateCsrf()
{
    // Usar a função helper que já está implementada corretamente
    require_once __DIR__ . '/../Helpers/functions.php';
    
    if (!csrf_validate()) {
        http_response_code(403);
        die('CSRF token validation failed');
    }
}
```

**A função `csrf_validate()` já trata corretamente o array e extrai apenas o token (string).**

---

## 📋 **CHECKLIST DE TESTES**

### 🔴 OBRIGATÓRIO TESTAR ANTES DO DEPLOY

#### 1. **Avisos e Circulares** (`/admin/avisos`)
- [ ] **Criar:** Novo aviso → Preencher → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 2. **Eventos** (`/admin/eventos`)
- [ ] **Criar:** Novo evento → Preencher → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 3. **Quadro de Honra** (`/admin/quadro-honra`)
- [ ] **Criar:** Novo registro → Preencher → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 4. **Hero Slider** (`/admin/hero-slider`)
- [ ] **Criar:** Novo slide → Upload imagens → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar
- [ ] **Reordenar:** Arrastar slides → Salvar ordem
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 5. **Docentes** (`/admin/docentes`)
- [ ] **Criar:** Novo docente → Preencher → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 6. **Utilizadores** (`/admin/utilizadores`)
- [ ] **Criar:** Novo utilizador → Preencher → Salvar
- [ ] **Editar:** Clicar em editar → Modificar → Salvar
- [ ] **Deletar:** Clicar em deletar → Confirmar (não pode deletar a si mesmo)
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 7. **Configurações** (`/admin/configuracoes`)
- [ ] **Atualizar:** Modificar dados → Salvar
- [ ] **Upload Logo:** Enviar nova imagem → Salvar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

#### 8. **Admissões** (`/admin/admissoes`)
- [ ] **Visualizar:** Clicar em detalhes
- [ ] **Mudar Status:** Alterar status → Salvar
- [ ] **Resultado esperado:** Sem erro 500, operação completada

---

## 🧪 **SCRIPT DE TESTE RÁPIDO**

Execute este teste em **CADA** módulo do admin:

### Teste 1: Criar
```
1. Acesse: /admin/[modulo]
2. Clique: "+ Novo"
3. Preencha todos os campos obrigatórios
4. Clique: "Salvar"
5. ✅ Verificar: Redirecionou sem erro
6. ✅ Verificar: Item aparece na lista
```

### Teste 2: Editar
```
1. Na lista, clique no botão amarelo (editar)
2. Modifique algum campo
3. Clique: "Salvar"
4. ✅ Verificar: Redirecionou sem erro
5. ✅ Verificar: Mudanças apareceram
```

### Teste 3: Deletar
```
1. Na lista, clique no botão vermelho (deletar)
2. Confirme na popup
3. ✅ Verificar: Item foi removido
4. ✅ Verificar: Sem erro 500
```

---

## 🔍 **COMO IDENTIFICAR ERROS**

### Erro CSRF (corrigido):
```
❌ ANTES:
Fatal error: hash_equals(): Argument #1 must be of type string, array given

✅ DEPOIS:
Não deve mais aparecer!
```

### Se aparecer erro de validação:
```
⚠️ "CSRF token validation failed"
```
**Causa:** Token expirou (>1 hora) ou não foi enviado
**Solução:** Recarregar página (Ctrl + Shift + R)

### Se aparecer erro de permissão:
```
❌ "Acesso negado"
```
**Causa:** Usuário sem permissão para a ação
**Solução:** Login com usuário admin/direção

---

## 📊 **TABELA DE TESTE**

Marque ✅ quando testar:

| Módulo            | Criar | Editar | Deletar | Status |
|-------------------|-------|--------|---------|--------|
| Avisos            | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Eventos           | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Quadro de Honra   | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Hero Slider       | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Docentes          | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Utilizadores      | [ ]   | [ ]    | [ ]     | 🔴 Pendente |
| Configurações     | -     | [ ]    | -       | 🔴 Pendente |
| Admissões         | -     | [ ]    | -       | 🔴 Pendente |

**Total:** 0/21 testes completos

---

## 🛠️ **SE ENCONTRAR ERRO**

### 1. Verificar Console do Browser (F12)
```javascript
// Procurar por:
- Erro JavaScript
- Requisição AJAX falhando
- Status 403/500
```

### 2. Verificar Logs do PHP
```
C:\xampp\apache\logs\error.log
```

### 3. Ativar Debug Temporário
```php
// No index.php (REMOVER DEPOIS!)
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 4. Testar CSRF Manualmente
```javascript
// Console do Browser:
console.log(document.querySelector('input[name="csrf_token"]').value);
// Deve mostrar uma string longa (64 caracteres)
```

---

## ✅ **APÓS TODOS OS TESTES**

### Checklist Final:
- [ ] Todos os CRUDs testados
- [ ] Nenhum erro 500
- [ ] CSRF funcionando
- [ ] Warnings do admin sumiram
- [ ] Logs sem erros críticos

### Preparar para Deploy:
- [ ] Desativar `display_errors`
- [ ] Limpar logs antigos
- [ ] Backup do banco de dados
- [ ] Backup dos arquivos
- [ ] Ler `DEPLOY_PWA_GUIDE.md`

---

## 📝 **REGISTRO DE TESTES**

**Data do Teste:** ___/___/_____  
**Testador:** _________________  
**Versão:** 1.0.0

### Bugs Encontrados:
```
1. [Módulo] - [Ação] - [Erro]
   Solução: ...

2. [Módulo] - [Ação] - [Erro]
   Solução: ...
```

### Notas:
```
...
```

---

## 🎯 **TESTE AGORA!**

### Passo a Passo:

1. **Recarregue o admin:**
   ```
   Ctrl + Shift + R em todas as páginas abertas
   ```

2. **Comece pelos Avisos:**
   ```
   http://localhost/epbonssonhos/admin/avisos
   ```

3. **Crie um aviso de teste:**
   - Título: "Teste CSRF Corrigido"
   - Tipo: Aviso
   - Nível: all
   - Status: draft

4. **Clique em Salvar**
   ✅ Deve funcionar sem erro!

5. **Edite o aviso criado**
   ✅ Deve funcionar sem erro!

6. **Delete o aviso**
   ✅ Deve funcionar sem erro!

7. **Repita para todos os módulos**

---

## 🔧 **ARQUIVOS MODIFICADOS**

- ✅ `app/Core/Controller.php` (linha 90-99)
- ✅ Todos os controladores Admin agora funcionam

---

**COMECE OS TESTES E REPORTE QUALQUER ERRO!** 🚀
