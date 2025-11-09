# 🚀 Instalação Rápida - Hero Slider

## ⚠️ PASSOS OBRIGATÓRIOS

### 1️⃣ EXECUTAR MIGRAÇÃO SQL

**Você DEVE executar o SQL antes de usar o Hero Slider!**

```bash
# Opção A: phpMyAdmin
1. Abra: http://localhost/phpmyadmin
2. Selecione database: epbonssonhos
3. Clique em "SQL"
4. Cole todo o conteúdo de: database/migrations/create_hero_slides_table.sql
5. Clique em "Executar"
```

```bash
# Opção B: Terminal (MySQL)
mysql -u root -p epbonssonhos < database/migrations/create_hero_slides_table.sql
```

**Verificar se criou:**
```sql
-- No phpMyAdmin, execute:
SELECT * FROM hero_slides;

-- Deve retornar 3 slides de exemplo
```

---

### 2️⃣ CRIAR PASTA DE UPLOADS

```powershell
# PowerShell
mkdir public\uploads\hero
```

**Ou manualmente:**
- Criar: `public/uploads/hero/`

---

### 3️⃣ REINICIAR SERVIDOR

```powershell
# Parar servidor (Ctrl + C)
# Reiniciar:
php -S localhost:8000 -t public
```

---

### 4️⃣ LIMPAR CACHE DO NAVEGADOR

```
# No navegador:
Ctrl + Shift + R
```

---

## ✅ TESTAR

### Teste 1: Admin Hero Slider

```
http://localhost:8000/admin/hero-slider
```

**Deve mostrar:**
- ✅ 3 slides listados
- ✅ Imagens de preview
- ✅ Botões de ação
- ✅ Drag & drop funcional

---

### Teste 2: Homepage

```
http://localhost:8000
```

**Deve mostrar:**
- ✅ Hero com altura reduzida (não gigante)
- ✅ Slides com transição
- ✅ Indicadores na parte inferior
- ✅ Layout proporcional

---

## 🐛 SE AINDA HOUVER ERRO

### Erro: "Table 'hero_slides' doesn't exist"

**Causa:** Migração não foi executada

**Solução:**
```sql
-- Execute a migração SQL conforme passo 1
```

---

### Erro: "Call to undefined function cart()"

**Causa:** Cache do navegador ou servidor

**Solução:**
```powershell
# 1. Parar servidor (Ctrl + C)
# 2. Limpar cache navegador (Ctrl + Shift + R)
# 3. Reiniciar servidor
php -S localhost:8000 -t public
```

---

### Hero muito grande na homepage

**Causa:** CSS antigo

**Solução:**
```
# Limpar cache:
Ctrl + Shift + Delete
# Ou abrir em modo anônimo:
Ctrl + Shift + N
```

---

## 📊 RESULTADO ESPERADO

### Homepage (Nova Aparência):

```
┌────────────────────────────────┐
│                                │
│  Melhor Futuro Para           │
│  Os Seus Filhos               │  ← Tamanho reduzido
│                                │
│  Educação de qualidade...     │
│                                │
│  [Ver Programas] [Inscrever]  │
│                                │
│         ● ● ●                  │  ← Indicadores
└────────────────────────────────┘
   ↑ Altura: 60vh (antes: 80vh)
```

### Admin Hero Slider:

```
┌────────────────────────────────────┐
│ 🎬 Hero Slider      [+ Novo Slide]│
├────────────────────────────────────┤
│ Slides do Hero                     │
│ Arraste para reordenar os slides   │
├────────────────────────────────────┤
│ ≡ [📷] Melhor Futuro... [✏️ 🗑️]   │
│       Educação de qualidade...     │
│       🟢 Ativo  Posição: 1        │
├────────────────────────────────────┤
│ ≡ [📷] Prepare-se Para... [✏️ 🗑️]  │
└────────────────────────────────────┘
```

---

## 🎨 MELHORIAS APLICADAS

### Homepage:
- ✅ Hero reduzido de 80vh para 60vh
- ✅ Fontes menores e mais legíveis
- ✅ Espaçamentos otimizados
- ✅ Melhor proporção visual

### Admin:
- ✅ CSS específico para cards
- ✅ Hover effects
- ✅ Drag & drop visual
- ✅ Badges coloridos
- ✅ Responsive design

---

## 📋 CHECKLIST FINAL

Antes de usar:
- [ ] Migração SQL executada
- [ ] Pasta uploads/hero criada
- [ ] Servidor reiniciado
- [ ] Cache limpo

Após instalar:
- [ ] 3 slides aparecem no admin
- [ ] Homepage carrega com hero
- [ ] Hero tem tamanho adequado
- [ ] Sem erros PHP

---

## 🆘 SUPORTE

**Se o erro persistir:**

1. **Verificar migração:**
```sql
SHOW TABLES LIKE 'hero_slides';
```

2. **Verificar arquivos:**
```powershell
ls public\assets\css\main.css
ls public\assets\css\hero-admin.css
```

3. **Ver logs do servidor:**
```
# Terminal onde o servidor está rodando
# Procure por erros em vermelho
```

4. **Testar em modo anônimo:**
```
Ctrl + Shift + N
http://localhost:8000
```

---

## ✅ CONCLUSÃO

**Após seguir todos os passos:**

1. ✅ Hero Slider funcional no admin
2. ✅ Homepage com visual melhorado
3. ✅ Sem erros PHP
4. ✅ Layout responsivo
5. ✅ Pronto para produção

---

**EXECUTE A MIGRAÇÃO SQL AGORA!** 🚀
