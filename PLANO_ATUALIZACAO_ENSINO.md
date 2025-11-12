# 📋 Plano de Atualização: "Cursos" → "Ensino"
**Escola Privada Bons Sonhos**  
**Data:** 09/11/2025

---

## 🎯 Objetivo

Atualizar toda a nomenclatura do site:
- **"Colégio"** → **"Ensino"** (nos menus)
- **"Cursos"** → **"Ensino"** (em textos e títulos)
- Manter URLs funcionais (`/cursos` continua funcionando)

---

## 📝 Mudanças Propostas

### 1️⃣ **Navegação Principal** (Menu)

**Atual:**
```
Início | A Escola ▾ (Sobre | Colégio) | ...
```

**Novo:**
```
Início | A Escola ▾ (Sobre | Ensino) | ...
```

---

### 2️⃣ **Rodapé (Footer)**

**Atual:**
```
Links Rápidos:
- Sobre Nós
- Colégio
- Admissões
```

**Novo:**
```
Links Rápidos:
- Sobre Nós
- Ensino
- Admissões
```

---

### 3️⃣ **Homepage - Seção de Cursos**

**Título Atual:**
```
Oferta Educativa
```

**Proposta 1 (Recomendado):**
```
Níveis de Ensino
```

**Proposta 2:**
```
Nosso Ensino
```

**Proposta 3:**
```
Oferta de Ensino
```

**👉 Qual prefere?**

---

### 4️⃣ **Página de Listagem** (`/cursos`)

**Título Atual:**
```
Oferta Educativa
Conheça os nossos níveis de ensino e programas educativos
```

**Novo:**
```
Níveis de Ensino
Conheça os nossos níveis de ensino e proposta pedagógica
```

---

### 5️⃣ **Página de Detalhes** (`/cursos/EP1`)

**Atual:**
```
[Badge: EP1]
Ensino Primário 1º Grau
Descrição do curso...
```

**Novo:**
```
[Badge: EP1]
Ensino Primário 1º Grau
Descrição do nível de ensino...
```

---

### 6️⃣ **Textos Genéricos**

Substituir em mensagens:
- ❌ "Nenhum curso disponível"
- ✅ "Nenhum nível de ensino disponível"

- ❌ "Ver Programas"
- ✅ "Ver Níveis de Ensino"

- ❌ "Inscrever-se neste Nível"
- ✅ "Inscrever-se" (já está correto)

---

### 7️⃣ **URLs e Rotas**

**MANTER compatibilidade:**
```php
// Rotas atuais (mantêm funcionando)
/cursos
/cursos/EP1
/cursos/EP2

// Opcional: Adicionar aliases
/ensino → redireciona para /cursos
/ensino/EP1 → redireciona para /cursos/EP1
```

**👉 Quer adicionar aliases `/ensino` ou manter apenas `/cursos`?**

---

### 8️⃣ **Nomes de Arquivos**

**Atual:**
```
app/Views/courses/
app/Controllers/CourseController.php
app/Models/Course.php
```

**Opção A (Recomendado):** Manter nomes técnicos em inglês
- Código interno continua "course"
- Apenas textos visíveis mudam

**Opção B:** Renomear tudo
- `courses/` → `teaching/`
- `CourseController` → `TeachingController`
- ⚠️ Mais trabalho, pode causar bugs

**👉 Recomendo Opção A. Concorda?**

---

## 📊 Resumo das Mudanças

### Textos Visíveis (Frontend)
| Antes | Depois |
|-------|--------|
| Colégio | Ensino |
| Oferta Educativa | Níveis de Ensino |
| Ver Programas | Ver Níveis de Ensino |
| curso/cursos | ensino (contexto) |

### Código Técnico (Backend)
| Item | Mudança |
|------|---------|
| URLs | Mantém `/cursos` |
| Controllers | Mantém `CourseController` |
| Models | Mantém `Course` |
| Views | Mantém pasta `courses/` |
| Variáveis | Mantém `$course`, `$courses` |

---

## ✅ Arquivos a Modificar

### Frontend (Textos Visíveis)
1. `app/Views/layouts/main.php` (menu + footer)
2. `app/Views/home/index.php` (seção de cursos)
3. `app/Views/courses/index.php` (página de listagem)
4. `app/Views/courses/show.php` (página de detalhes)
5. `app/Views/sitemap.php` (comentários)

### Opcional
- Adicionar rota `/ensino` como alias
- Atualizar meta descriptions

---

## 🎨 Terminologia Consistente

### Usar:
✅ **"Ensino"** - No menu e links principais  
✅ **"Níveis de Ensino"** - Para descrever EP1, EP2, ESG1, etc  
✅ **"Proposta Pedagógica"** - Em vez de "programas educativos"  
✅ **"Nível"** - Ao falar de um específico (EP1 é um "nível")

### Evitar:
❌ "Curso" - substituir por "ensino" ou "nível"  
❌ "Programa" - substituir por "nível de ensino"  
❌ "Colégio" - substituir por "ensino"

---

## ❓ Decisões Necessárias

Por favor, confirme:

1. **Título da seção na homepage:**
   - [ ] Níveis de Ensino (recomendado)
   - [ ] Nosso Ensino
   - [ ] Oferta de Ensino
   - [ ] Outro: _______________

2. **Adicionar alias `/ensino`?**
   - [ ] Sim, adicionar redirect
   - [ ] Não, manter apenas `/cursos`

3. **Renomear arquivos técnicos?**
   - [ ] Não, manter nomes em inglês (recomendado)
   - [ ] Sim, renomear tudo

4. **Botão na homepage:**
   - [ ] "Ver Níveis de Ensino"
   - [ ] "Conhecer Nosso Ensino"
   - [ ] "Explorar Níveis"
   - [ ] Outro: _______________

---

## 🚀 Próximos Passos

Após sua confirmação:
1. ✅ Atualizar textos no menu e footer
2. ✅ Atualizar títulos das páginas
3. ✅ Atualizar mensagens e labels
4. ✅ Testar todos os links
5. ✅ Verificar responsividade
6. ✅ Documentar mudanças

---

## ⏱️ Estimativa

- **Mudanças de texto:** 10-15 minutos
- **Adicionar aliases (se escolher):** 5 minutos
- **Testes:** 5 minutos
- **Total:** ~20-25 minutos

---

**🔔 Aguardando suas decisões para prosseguir!**

**Perguntas importantes:**
1. Título para seção de cursos na homepage?
2. Adicionar alias `/ensino`?
3. Qual texto para o botão principal?
