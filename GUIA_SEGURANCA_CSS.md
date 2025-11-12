# 🛡️ Guia de Segurança CSS
**Evitar que mudanças afetem outras páginas**

---

## 🎯 Princípio Fundamental

> **"Classes específicas, mudanças controladas"**

Sempre usar **prefixos** e **seletores específicos** para evitar efeitos colaterais.

---

## ✅ Classes SEGURAS (podem usar livremente)

### Classes com Prefixos Específicos

```css
/* ✅ SEGURO - Apenas eventos */
.event-item { }
.event-date { }
.event-info { }

/* ✅ SEGURO - Apenas cursos */
.course-card { }
.course-icon { }

/* ✅ SEGURO - Apenas avisos */
.notice-card { }
.notice-badge { }

/* ✅ SEGURO - Apenas hero */
.hero-title { }
.hero-content { }
```

---

## ⚠️ Classes PERIGOSAS (cuidado!)

### Classes Globais

```css
/* ⚠️ PERIGO - Afeta TODAS as páginas */
.container { }
.section { }
.section-title { }
.btn { }
.cards-grid { }
.link-arrow { }
```

**Se precisar modificar:**
1. Perguntar primeiro
2. Usar seletores mais específicos
3. Testar em TODAS as páginas

---

## 📋 Regras de Ouro

### 1. Use Prefixos Específicos

```css
/* ❌ RUIM - Genérico */
.card { }
.item { }
.list { }

/* ✅ BOM - Específico */
.event-card { }
.event-item { }
.events-list { }
```

### 2. Use :not() para Evitar Conflitos

```css
/* ❌ RUIM - Afeta todos os botões */
.btn {
    color: white;
}

/* ✅ BOM - Apenas primary, não outline */
.btn-primary:not(.btn-outline) {
    color: white;
}
```

### 3. Documente Cada Mudança

```css
/* CORREÇÃO: Eventos invisíveis - estava com display: none */
.events-list {
    display: flex !important;
}
```

### 4. Use !important Apenas em Fixes

```css
/* ❌ RUIM - No arquivo principal */
.container {
    max-width: 1200px !important;
}

/* ✅ BOM - Em fixes-post-consolidation.css */
.event-item {
    display: flex !important;  /* Override necessário */
}
```

---

## 🔍 Antes de Modificar CSS

### Checklist Rápido

- [ ] A classe tem prefixo específico?
- [ ] Vai afetar outras páginas?
- [ ] Está documentado?
- [ ] Testei em outras páginas?

### Teste de Segurança

```bash
# Buscar onde a classe é usada
grep -r "nome-da-classe" app/Views/

# Se aparecer em várias páginas = PERIGO!
# Se aparecer em uma página = OK
```

---

## 🎨 Padrão de Nomenclatura

### Para Nova Página/Seção

```
[página]-[elemento]-[modificador]
```

**Exemplos:**
```css
/* Página de professores */
.teachers-grid { }
.teacher-card { }
.teacher-photo { }
.teacher-bio { }

/* Página de admissões */
.admissions-form { }
.admission-step { }
.admission-field { }
```

---

## 📝 Onde Adicionar CSS

### 1. fixes-post-consolidation.css
**Quando:**
- Correções pontuais
- Overrides necessários
- Hotfixes

```css
/* CORREÇÃO: [descrição] */
.classe-especifica {
    propriedade: valor !important;
}
```

### 2. Novo arquivo CSS
**Quando:**
- Página inteira nova
- Muitos estilos específicos

```html
<!-- Em layouts/main.php -->
<link rel="stylesheet" href="/assets/css/nome-pagina.css">
```

### 3. Inline styles
**Quando:**
- Valores dinâmicos (PHP)
- Estilo único (uma vez)

```html
<div style="background-image: url(<?= $image ?>)">
```

---

## 🚨 Sinais de Alerta

### Se você está fazendo isso, PARE!

```css
/* ❌ PERIGO */
* { }                    /* Seletor universal */
.btn { }                 /* Classe global sem :not() */
.container { }           /* Classe de layout */
body { }                 /* Tag global */
div { }                  /* Tag genérica */

/* ⚠️ CUIDADO */
.section { }             /* Pode afetar todas as seções */
.card { }                /* Muito genérico */
.item { }                /* Muito genérico */
```

---

## ✅ Exemplos Corretos

### Modificar Eventos

```css
/* ✅ CORRETO - Específico */
.events-list {
    display: flex;
}

.event-item {
    padding: 1rem;
}

.event-date {
    background: blue;
}
```

### Modificar Botões

```css
/* ✅ CORRETO - Usa :not() */
.btn-primary:not(.btn-outline) {
    background: blue;
}

/* ✅ CORRETO - Classe específica */
.events-preview .btn {
    margin-top: 2rem;
}
```

### Modificar Layout

```css
/* ✅ CORRETO - Escopo limitado */
.events-preview .container {
    max-width: 800px;
}

/* ❌ ERRADO - Afeta tudo */
.container {
    max-width: 800px;
}
```

---

## 🎯 Fluxo de Trabalho Seguro

```
1. Identificar o que precisa mudar
   ↓
2. Verificar se a classe é global ou específica
   ↓
3. Se GLOBAL → Perguntar ou usar seletor mais específico
   ↓
4. Se ESPECÍFICA → Modificar com segurança
   ↓
5. Documentar a mudança
   ↓
6. Testar na página atual
   ↓
7. Testar em outras páginas principais
   ↓
8. Commit!
```

---

## 📊 Mapa de Classes

### GLOBAIS (⚠️ Cuidado)
- `.container`
- `.section`
- `.section-title`
- `.section-header`
- `.btn`, `.btn-primary`, `.btn-outline`
- `.cards-grid`
- `.link-arrow`
- `.empty-state`

### ESPECÍFICAS (✅ Seguras)

**Homepage:**
- `.hero-*`
- `.course-*`
- `.notice-*`
- `.event-*`
- `.cta-section`

**Outras páginas:**
- Use prefixos similares
- Ex: `.teachers-*`, `.admission-*`, `.gallery-*`

---

## 💡 Dicas Extras

### 1. Copiar Padrões Existentes

```css
/* Já existe: */
.course-card { }
.course-icon { }

/* Criar similar para professores: */
.teacher-card { }
.teacher-photo { }
```

### 2. Reutilizar Estruturas

```html
<!-- Padrão existente -->
<div class="cards-grid">
    <div class="course-card">...</div>
</div>

<!-- Aplicar em nova página -->
<div class="cards-grid">
    <div class="teacher-card">...</div>
</div>
```

### 3. Usar Variáveis CSS

```css
/* ✅ BOM - Usa variáveis */
.event-date {
    background: var(--primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
}

/* ❌ RUIM - Valores fixos */
.event-date {
    background: #5B68F4;
    padding: 24px;
    border-radius: 8px;
}
```

---

## 🆘 Em Caso de Dúvida

### SEMPRE perguntar antes de:

1. ❓ Modificar classes globais
2. ❓ Adicionar !important em classes globais
3. ❓ Criar classes sem prefixo
4. ❓ Alterar variáveis CSS
5. ❓ Modificar páginas não mencionadas

### Formato da pergunta:

```
Preciso modificar [classe/elemento]
Para [objetivo]
Isso vai afetar [páginas]?
Qual a melhor abordagem?
```

---

## ✅ Status Atual

### CSS Organizado ✅
- Prefixos específicos implementados
- Classes globais identificadas
- Padrão de nomenclatura definido
- Documentação completa

### Próximos Passos
1. Aplicar padrão em novas páginas
2. Seguir este guia religiosamente
3. Perguntar em caso de dúvida

---

**⚡ Regra de Ouro:**  
> "Se não tem prefixo específico, pergunte antes de mexer!"

**Versão:** 1.0  
**Data:** 09/11/2025
