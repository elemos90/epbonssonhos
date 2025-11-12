# 🧪 Como Testar a Consolidação CSS

## ✅ Passo 1: Iniciar o XAMPP
```bash
# Abrir XAMPP Control Panel
# Iniciar Apache e MySQL
```

## ✅ Passo 2: Abrir o Site no Navegador
```
URL: http://localhost/epbonssonhos/public
```

## ✅ Passo 3: Verificar Console do Navegador (F12)

### Abrir DevTools:
- **Chrome/Edge:** F12 ou Ctrl+Shift+I
- **Firefox:** F12 ou Ctrl+Shift+K

### Na aba Network:
1. Filtrar por "CSS"
2. Recarregar página (Ctrl+F5)
3. **DEVE VER:** Apenas 2 requisições CSS:
   - `main-consolidated.css` (~223 KB)
   - `dynamic-colors.php`

### Na aba Console:
- **NÃO deve ter erros** em vermelho
- Se tiver avisos (warnings) em amarelo, tudo bem

## ✅ Passo 4: Verificar Estilos Visuais

### Homepage deve ter:
- ✅ Header com logo e menu
- ✅ Hero section com imagem
- ✅ Botões estilizados
- ✅ Cards de avisos/cursos
- ✅ Footer com informações

### Testar Dark Mode:
1. Procurar botão de tema (lua/sol)
2. Clicar e alternar
3. **Cores devem mudar** suavemente

### Testar Responsividade:
1. No DevTools, clicar no ícone de mobile (Ctrl+Shift+M)
2. Escolher "iPhone 12 Pro" ou similar
3. **Layout deve se adaptar** para mobile

## ✅ Passo 5: Testar Páginas Principais

### Navegue para:
- [ ] **/avisos** - Deve carregar cards de avisos
- [ ] **/calendario** - Calendário de eventos
- [ ] **/quadro-honra** - Quadro de honra
- [ ] **/cursos** - Oferta educativa
- [ ] **/docentes** - Lista de professores
- [ ] **/admissoes** - Formulário de admissão

### Todas devem:
- ✅ Carregar rapidamente
- ✅ Ter estilos aplicados corretamente
- ✅ Ser responsivas (testar mobile)

## ✅ Passo 6: Testar Admin Panel

```
URL: http://localhost/epbonssonhos/public/admin/login

Credenciais:
- Email: admin@epbonssonhos.co.mz
- Senha: admin
```

### Verificar:
- [ ] Página de login estilizada
- [ ] Após login, dashboard com menu lateral
- [ ] Estilos admin aplicados corretamente
- [ ] Sem erros no console

## ✅ Passo 7: Comparar Performance

### Método 1: Chrome DevTools (Lighthouse)
1. F12 → aba "Lighthouse"
2. Selecionar "Performance"
3. Clicar "Analyze page load"
4. **Esperar resultado** → Score deve ser >80

### Método 2: Network Tab
**Antes (com 26 arquivos CSS):**
- Tempo total: ~800-1200ms
- Requisições: 26 CSS files

**Depois (com 2 arquivos CSS):**
- Tempo total: ~200-400ms ⚡
- Requisições: 2 CSS files
- **Melhoria esperada: 50-70% mais rápido**

## ✅ Passo 8: Verificar Cache

1. Recarregar página normalmente (F5)
2. Verificar Network tab:
   - `main-consolidated.css` deve mostrar "200" na primeira vez
   - Recarregar novamente
   - Deve mostrar "304 Not Modified" ou "(from disk cache)"

## 🔍 Problemas Comuns

### Problema: Estilos não aplicados
**Solução:**
```bash
# Limpar cache do navegador
Ctrl+Shift+Delete → Limpar cache

# Recarregar forçado
Ctrl+F5 ou Ctrl+Shift+R
```

### Problema: Erro 404 no CSS
**Solução:**
```bash
# Verificar se arquivo existe
ls public/assets/css/main-consolidated.css
ls public/assets/css/admin-consolidated.css

# Se não existir, regenerar
# Ver arquivo: consolidate-css.ps1
```

### Problema: Dark mode não funciona
**Solução:**
- Verificar console por erros JavaScript
- CSS dark mode está incluído em `main-consolidated.css`
- Verificar se JavaScript `main.js` está carregando

### Problema: Layout quebrado
**Solução:**
```bash
# Reverter para backup
Copy-Item public\assets\css\backup-original\*.css public\assets\css\ -Force

# Editar layouts
# Remover referência a *-consolidated.css
# Adicionar de volta os 26 links originais
```

## 📊 Métricas de Sucesso

### ✅ Consolidação bem-sucedida se:
1. ✅ Homepage carrega sem erros
2. ✅ Estilos aplicados corretamente
3. ✅ Dark mode funciona
4. ✅ Responsivo em mobile
5. ✅ Admin panel estilizado
6. ✅ Network mostra apenas 2 arquivos CSS
7. ✅ Lighthouse score >80
8. ✅ Tempo de carregamento reduzido

## 🚀 Próximos Passos

### Se tudo funcionar:
1. ✅ Fazer commit das alterações
   ```bash
   git add .
   git commit -m "feat: consolidar CSS (26→2 arquivos, +70% performance)"
   ```

2. ✅ Considerar minificação
   - Reduzir 223 KB para ~140 KB (-37%)
   
3. ✅ Deploy para produção
   - Testar em servidor de staging primeiro

### Se algo falhar:
1. ⚠️ Reverter para backup
2. ⚠️ Reportar erro com screenshots
3. ⚠️ Verificar relatório: `CSS_CONSOLIDATION_REPORT.md`

---

## 📞 Contato

**Dúvidas ou problemas?**  
📧 egaslemos@gmail.com  
📱 +258 87 912 8683

---

**Data de criação:** 2025-11-09  
**Versão:** 1.0  
**Autor:** EP Bons Sonhos - Dev Team
