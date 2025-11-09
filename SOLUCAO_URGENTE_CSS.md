# 🚨 SOLUÇÃO URGENTE: CSS Não Carrega

## TESTE RÁPIDO

### 1. Abra este arquivo de teste:
```
http://localhost/epbonssonhos/test-css.html
```

**Se aparecer estilizado:** CSS está OK, é cache do navegador  
**Se aparecer sem estilo:** Problema na configuração

---

## SOLUÇÃO 1: LIMPAR CACHE COMPLETAMENTE

### Chrome/Edge:

```
1. Pressione F12 (abrir DevTools)
2. Clique com botão direito no ícone de reload
3. Selecione "Limpar cache e fazer hard reload"
```

**OU:**

```
1. Ctrl + Shift + Delete
2. Marcar "Imagens e arquivos em cache"
3. Intervalo: "Todo o período"
4. Limpar dados
5. Fechar navegador
6. Reabrir
```

---

## SOLUÇÃO 2: MODO ANÔNIMO

```
1. Ctrl + Shift + N (Chrome/Edge)
2. Acessar: http://localhost/epbonssonhos/admin/hero-slider
3. Login: admin@epbonssonhos.co.mz / admin
```

Se funcionar em modo anônimo = É CACHE!

---

## SOLUÇÃO 3: VERIFICAR ARQUIVOS CSS

### Teste 1: CSS Admin
```
http://localhost/epbonssonhos/public/assets/css/admin.css
```
**Deve mostrar:** Código CSS  
**Se der 404:** Arquivo não existe

### Teste 2: CSS Hero
```
http://localhost/epbonssonhos/public/assets/css/hero-admin.css
```
**Deve mostrar:** Código CSS  
**Se der 404:** Arquivo não existe

---

## SOLUÇÃO 4: REINICIAR APACHE

### XAMPP Control Panel:

```
1. Abrir XAMPP Control Panel
2. Clicar em "Stop" no Apache
3. Aguardar 5 segundos
4. Clicar em "Start" no Apache
5. Recarregar página (Ctrl + F5)
```

---

## SOLUÇÃO 5: DESABILITAR CACHE NO DEVTOOLS

### Permanente durante desenvolvimento:

```
1. F12 (abrir DevTools)
2. Settings (ícone de engrenagem)
3. Preferences
4. Marcar: "Disable cache (while DevTools is open)"
5. Manter DevTools aberto
6. Recarregar página
```

---

## DIAGNÓSTICO

### Abra o Console (F12 → Console):

Se aparecer erros tipo:
```
Failed to load resource: net::ERR_CACHE_MISS
```
= **CACHE**

Se aparecer:
```
404 Not Found
```
= **ARQUIVO NÃO EXISTE**

Se aparecer:
```
403 Forbidden
```
= **PERMISSÃO**

---

## SOLUÇÃO DEFINITIVA

### Adicionar meta tag no layout:

Edite: `app/Views/layouts/admin.php`

Adicione no `<head>`:
```html
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
```

---

## TESTE FINAL

### Arquivo de Debug

Acesse:
```
http://localhost/epbonssonhos/test-css.html
```

1. Veja a página
2. Abra Console (F12)
3. Veja mensagens de log
4. Verifique quais CSS carregaram

---

## SE NADA FUNCIONAR

### Opção A: Firefox

Teste no Firefox - cache diferente:
```
1. Abrir Firefox
2. http://localhost/epbonssonhos/admin/hero-slider
3. Se funcionar = é cache do Chrome
```

### Opção B: Limpar tudo e recomeçar

```powershell
# PowerShell - rodar na pasta do projeto

# 1. Parar Apache no XAMPP

# 2. Limpar cache do navegador (Ctrl+Shift+Delete)

# 3. Aguardar 30 segundos

# 4. Iniciar Apache

# 5. Abrir navegador em modo anônimo

# 6. Acessar
http://localhost/epbonssonhos/admin/hero-slider
```

---

## CHECKLIST

- [ ] Teste em modo anônimo
- [ ] DevTools aberto com "Disable cache"
- [ ] Apache reiniciado
- [ ] Cache do navegador limpo
- [ ] Teste em outro navegador
- [ ] Arquivos CSS acessíveis via URL direta

---

## CONTATO DE EMERGÊNCIA

Se absolutamente nada funcionar:

1. Tire screenshot do Console (F12)
2. Acesse: http://localhost/epbonssonhos/test-css.html
3. Copie o que aparece no Console
4. Me envie

---

**TENTE MODO ANÔNIMO PRIMEIRO!** 
**É 90% de chance de ser cache!**
