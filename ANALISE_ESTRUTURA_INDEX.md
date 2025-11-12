# 📊 Análise Estrutura - Homepage (index.php)
**Escola Privada Bons Sonhos**  
**Data:** 09/11/2025  
**Status:** ✅ Referência para Futuras Páginas

---

## 🎯 Objetivo

Este documento analisa a estrutura da **homepage** (`app/Views/home/index.php`) para garantir que:
1. O CSS esteja bem organizado
2. Mudanças futuras não afetem outras páginas
3. Exista um padrão claro para aplicar em outras páginas

---

## 📋 Estrutura da Homepage

### Seções Principais

```
┌─────────────────────────────────┐
│ 1. Hero Section (Slider)       │ ← Topo com slides rotativos
├─────────────────────────────────┤
│ 2. Oferta Educativa             │ ← Cards de cursos
├─────────────────────────────────┤
│ 3. Avisos e Circulares          │ ← Notices grid
├─────────────────────────────────┤
│ 4. Próximos Eventos             │ ← Events list
├─────────────────────────────────┤
│ 5. CTA Section                  │ ← Call-to-action
└─────────────────────────────────┘
```

---

## 🎨 Classes CSS Usadas na Homepage

### 1️⃣ **Hero Section**

```html
<section class="hero">
    <div class="hero-background">
        <div class="hero-slide active"></div>
    </div>
    <div class="hero-container active">
        <div class="hero-content">
            <h1 class="hero-title">
                <span class="highlight"></span>
            </h1>
            <p class="hero-subtitle"></p>
            <div class="hero-buttons">
                <a class="btn btn-primary btn-large"></a>
                <a class="btn btn-outline btn-large"></a>
            </div>
        </div>
        <div class="hero-image">
            <img>
        </div>
    </div>
    <div class="hero-indicators">
        <button class="hero-indicator active"></button>
    </div>
</section>
```

**Classes específicas da Hero:**
- `.hero` - Container principal
- `.hero-background` - Fundo com slides
- `.hero-slide` - Cada slide individual
- `.hero-container` - Conteúdo do slide
- `.hero-content` - Texto e botões
- `.hero-title` - Título principal
- `.hero-subtitle` - Subtítulo
- `.hero-buttons` - Container de botões
- `.hero-image` - Imagem lateral
- `.hero-indicators` - Indicadores de slides
- `.hero-indicator` - Cada indicador

**⚠️ IMPORTANTE:** Classes com prefixo `.hero-` são **EXCLUSIVAS** desta seção e não devem afetar outras páginas.

---

### 2️⃣ **Oferta Educativa (Cursos)**

```html
<section class="section courses-preview with-waves">
    <div class="section-blob"></div>
    <div class="container">
        <h2 class="section-title center">Oferta Educativa</h2>
        <div class="cards-grid">
            <div class="course-card">
                <div class="course-icon">
                    <span>EP1</span>
                </div>
                <h3></h3>
                <p></p>
                <a class="link-arrow">
                    Saiba mais <span>→</span>
                </a>
            </div>
        </div>
    </div>
</section>
```

**Classes usadas:**
- `.section` - Container base de seção (GLOBAL)
- `.courses-preview` - Específico de cursos
- `.with-waves` - Decoração de ondas
- `.section-blob` - Elemento decorativo
- `.container` - Container responsivo (GLOBAL)
- `.section-title` - Título de seção (GLOBAL)
- `.center` - Modificador de centralização
- `.cards-grid` - Grid de cards (GLOBAL)
- `.course-card` - Card individual de curso
- `.course-icon` - Ícone do curso
- `.link-arrow` - Link com seta (GLOBAL)

**⚠️ Classes GLOBAIS afetam todas as páginas:**
- `.section`
- `.container`
- `.section-title`
- `.cards-grid`
- `.link-arrow`

**Classes ESPECÍFICAS de cursos (apenas esta seção):**
- `.courses-preview`
- `.course-card`
- `.course-icon`

---

### 3️⃣ **Avisos e Circulares**

```html
<section class="section notices-preview">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Avisos e Circulares</h2>
            <a class="btn-text">Ver todos</a>
        </div>
        <div class="notices-grid">
            <article class="notice-card">
                <span class="notice-badge notice-aviso">Aviso</span>
                <h3><a href=""></a></h3>
                <p></p>
                <div class="notice-meta">
                    <time></time>
                </div>
            </article>
        </div>
    </div>
</section>
```

**Classes usadas:**
- `.section` (GLOBAL)
- `.notices-preview` - Específico de avisos
- `.container` (GLOBAL)
- `.section-header` (GLOBAL)
- `.section-title` (GLOBAL)
- `.btn-text` - Link estilo botão texto (GLOBAL)
- `.notices-grid` - Grid de avisos
- `.notice-card` - Card de aviso individual
- `.notice-badge` - Badge de tipo
- `.notice-aviso`, `.notice-circular` - Modificadores
- `.notice-meta` - Metadados do aviso

**⚠️ Classes GLOBAIS:**
- `.section`
- `.container`
- `.section-header`
- `.section-title`
- `.btn-text`

**Classes ESPECÍFICAS de avisos:**
- `.notices-preview`
- `.notices-grid`
- `.notice-card`
- `.notice-badge`
- `.notice-meta`

---

### 4️⃣ **Próximos Eventos**

```html
<section class="section events-preview bg-light">
    <div class="container">
        <h2 class="section-title">Próximos Eventos</h2>
        <div class="events-list">
            <div class="event-item">
                <div class="event-date">
                    <span class="day">25</span>
                    <span class="month">Nov</span>
                </div>
                <div class="event-info">
                    <h4></h4>
                    <p></p>
                </div>
            </div>
        </div>
        <div class="empty-state">
            <p>Nenhum evento...</p>
        </div>
    </div>
</section>
```

**Classes usadas:**
- `.section` (GLOBAL)
- `.events-preview` - Específico de eventos
- `.bg-light` - Fundo claro (GLOBAL)
- `.container` (GLOBAL)
- `.section-title` (GLOBAL)
- `.events-list` - Lista de eventos
- `.event-item` - Item individual
- `.event-date` - Data do evento
- `.day`, `.month` - Partes da data
- `.event-info` - Informações do evento
- `.empty-state` (GLOBAL)

**⚠️ Classes GLOBAIS:**
- `.section`
- `.container`
- `.section-title`
- `.bg-light`
- `.empty-state`

**Classes ESPECÍFICAS de eventos:**
- `.events-preview`
- `.events-list`
- `.event-item`
- `.event-date`
- `.event-info`

---

### 5️⃣ **CTA Section**

```html
<section class="cta-section">
    <div class="container">
        <h2>✨ Pronto para fazer parte...</h2>
        <p></p>
        <div style="display: flex...">
            <a class="btn btn-large btn-white"></a>
            <a class="btn btn-large btn-secondary"></a>
        </div>
    </div>
</section>
```

**Classes usadas:**
- `.cta-section` - Seção CTA específica
- `.container` (GLOBAL)
- `.btn` (GLOBAL)
- `.btn-large` (GLOBAL)
- `.btn-white` - Botão branco
- `.btn-secondary` (GLOBAL)

**⚠️ Classes GLOBAIS:**
- `.container`
- `.btn`, `.btn-large`, `.btn-secondary`

**Classes ESPECÍFICAS:**
- `.cta-section`
- `.btn-white`

---

## 🎨 Sistema de Classes CSS

### Classes GLOBAIS (Afetam TODAS as páginas)

```css
/* Layout */
.container
.section
.section-header
.section-title

/* Grids */
.cards-grid
.notices-grid

/* Botões */
.btn
.btn-primary
.btn-secondary
.btn-outline
.btn-large
.btn-small
.btn-text

/* Links */
.link-arrow

/* Estados */
.empty-state
.bg-light

/* Decoração */
.highlight
```

### Classes ESPECÍFICAS (Apenas em páginas/seções específicas)

```css
/* Hero (Homepage) */
.hero
.hero-*

/* Cursos */
.courses-preview
.course-card
.course-icon

/* Avisos */
.notices-preview
.notice-card
.notice-badge
.notice-meta

/* Eventos */
.events-preview
.events-list
.event-item
.event-date
.event-info

/* CTA */
.cta-section
```

---

## 📁 Organização Atual do CSS

### Arquivos CSS Carregados

```
1. main-consolidated.css (223 KB)
   ├── Variáveis CSS
   ├── Reset e base
   ├── Layout global
   ├── Componentes globais
   ├── Hero
   ├── Cursos
   ├── Avisos
   ├── Eventos
   ├── CTA
   └── Responsive

2. fixes-post-consolidation.css (~20 KB)
   ├── Correções de eventos
   ├── Correções de CTA
   ├── Correções de botões
   ├── Correções de títulos
   └── Correções de animações

3. dynamic-colors.php
   └── Cores dinâmicas do admin
```

---

## ⚠️ REGRAS DE SEGURANÇA CSS

### ✅ FAZER

1. **Usar classes específicas com prefixos**
   ```css
   /* ✅ BOM - Específico */
   .events-list { }
   .event-item { }
   
   /* ✅ BOM - Com :not() */
   .btn-primary:not(.btn-outline) { }
   ```

2. **Usar !important apenas em fixes**
   ```css
   /* ✅ BOM - Em fixes-post-consolidation.css */
   .event-item {
       display: flex !important;
   }
   ```

3. **Documentar cada alteração**
   ```css
   /* CORREÇÃO: Events List - estava invisível */
   .events-list {
       display: flex !important;
   }
   ```

### ❌ NÃO FAZER

1. **Classes genéricas demais**
   ```css
   /* ❌ RUIM - Afeta tudo */
   .card { }
   .list { }
   .item { }
   ```

2. **Alterar classes globais sem cuidado**
   ```css
   /* ❌ PERIGO - Afeta TODAS as páginas */
   .container {
       max-width: 800px; /* Pode quebrar outras páginas */
   }
   ```

3. **Misturar estilos globais e específicos**
   ```css
   /* ❌ RUIM - Confuso */
   .btn.event-item { }
   ```

---

## 📊 Mapa de Dependências

```
Homepage (index.php)
│
├── Classes GLOBAIS (usadas em TODAS as páginas)
│   ├── .container
│   ├── .section
│   ├── .section-title
│   ├── .btn, .btn-primary, .btn-outline
│   ├── .cards-grid
│   └── .link-arrow
│
└── Classes ESPECÍFICAS (apenas na homepage)
    ├── .hero-*
    ├── .course-*
    ├── .notice-*
    ├── .event-*
    └── .cta-section
```

---

## 🎯 Recomendações para Futuras Páginas

### 1. **Página de Cursos** (`/cursos`)

**Reutilizar:**
- `.container`
- `.section`
- `.section-title`
- `.course-card` (já existente)
- `.btn-primary`

**Criar novas (se necessário):**
- `.course-detail` (para página individual)
- `.course-curriculum` (para grade curricular)
- `.course-teachers` (para professores)

### 2. **Página de Avisos** (`/avisos`)

**Reutilizar:**
- `.container`
- `.section`
- `.notice-card` (já existente)
- `.notice-badge` (já existente)

**Criar novas (se necessário):**
- `.notice-detail` (para página individual)
- `.notice-filters` (para filtros)
- `.notice-archive` (para arquivo)

### 3. **Página de Calendário** (`/calendario`)

**Reutilizar:**
- `.container`
- `.section`
- `.event-item` (já existente)
- `.event-date` (já existente)

**Criar novas (se necessário):**
- `.calendar-grid` (para grade mensal)
- `.calendar-day` (para cada dia)
- `.calendar-event` (diferente de event-item)

---

## 🔧 Como Adicionar CSS Seguro

### Opção 1: Adicionar ao fixes-post-consolidation.css

```css
/* CORREÇÃO: Nova seção - [descrição] */
.nova-secao-especifica {
    /* Estilos... */
}
```

**Quando usar:**
- Correções pontuais
- Overrides necessários
- Hotfixes

### Opção 2: Criar arquivo CSS específico

```css
/* public/assets/css/cursos.css */
.course-detail {
    /* Estilos específicos da página de cursos */
}
```

**Quando usar:**
- Página com muitos estilos específicos
- Evitar crescimento do fixes
- Manter organização

### Opção 3: Inline styles (último recurso)

```html
<div style="display: flex; gap: 1rem;">
```

**Quando usar:**
- Estilos únicos (uma vez só)
- Valores dinâmicos
- Protótipos rápidos

---

## ✅ Checklist de Segurança CSS

Antes de adicionar/modificar CSS, verificar:

- [ ] A classe tem prefixo específico? (ex: `event-`, `course-`)
- [ ] Vai afetar outras páginas? (testar!)
- [ ] Está documentado com comentário?
- [ ] Usa `:not()` se necessário para evitar conflitos?
- [ ] Tem fallback para navegadores antigos?
- [ ] É responsivo (mobile-first)?
- [ ] Segue o padrão de nomenclatura?
- [ ] Foi testado em dark mode?

---

## 📝 Padrão de Nomenclatura

### BEM (Block Element Modifier)

```css
/* Block */
.course-card { }

/* Element */
.course-card__icon { }
.course-card__title { }
.course-card__description { }

/* Modifier */
.course-card--featured { }
.course-card--large { }
```

### Padrão Atual (Híbrido)

```css
/* Elemento pai */
.course-card { }

/* Filhos diretos (sem __) */
.course-icon { }
.course-title { }

/* Estados */
.course-card:hover { }
.course-card.active { }
```

---

## 🎨 Variáveis CSS Disponíveis

```css
/* Cores */
--primary: #5B68F4
--primary-dark: #4854D9
--secondary: #FF6B35
--white: #FFFFFF
--gray-900: #1F2937
--gray-600: #4B5563

/* Espaçamento */
--spacing-sm: 0.5rem
--spacing-md: 1rem
--spacing-lg: 1.5rem
--spacing-xl: 2rem
--spacing-2xl: 3rem
--spacing-3xl: 4rem

/* Border Radius */
--radius-sm: 4px
--radius-md: 6px
--radius-lg: 8px
--radius-xl: 12px
--radius-full: 9999px

/* Shadows */
--shadow-sm
--shadow-md
--shadow-lg
--shadow-xl

/* Transitions */
--transition-base: 0.3s ease
```

---

## 🚨 Problemas a Evitar

### 1. Conflito de Especificidade

```css
/* ❌ PROBLEMA */
.btn { color: white; }
.btn-primary { color: white; }  /* Redundante */

/* ✅ SOLUÇÃO */
.btn { color: white; }
/* btn-primary herda */
```

### 2. !important Excessivo

```css
/* ❌ PROBLEMA */
.event-item {
    display: flex !important;
    gap: 1rem !important;
    padding: 1rem !important;
    /* ... tudo com !important */
}

/* ✅ SOLUÇÃO */
.event-item {
    display: flex !important;  /* Apenas onde necessário */
    gap: 1rem;
    padding: 1rem;
}
```

### 3. Classes Genéricas

```css
/* ❌ PROBLEMA */
.card { }   /* Afeta TODOS os cards */
.list { }   /* Afeta TODAS as listas */

/* ✅ SOLUÇÃO */
.event-card { }   /* Específico */
.events-list { }  /* Específico */
```

---

## 📞 Em Caso de Dúvida

**SEMPRE PERGUNTAR** antes de:
- Modificar classes globais (`.container`, `.section`, `.btn`)
- Adicionar `!important` em classes globais
- Criar novas classes sem prefixo
- Alterar variáveis CSS
- Modificar páginas não mencionadas

---

## ✅ Status Atual

### Homepage ✅ Totalmente Funcional
- [x] Hero Section
- [x] Oferta Educativa
- [x] Avisos e Circulares
- [x] Próximos Eventos
- [x] CTA Section
- [x] Botões flutuantes
- [x] Dark mode
- [x] Responsivo

### CSS ✅ Organizado
- [x] main-consolidated.css (base)
- [x] fixes-post-consolidation.css (correções)
- [x] dynamic-colors.php (cores dinâmicas)
- [x] Documentado
- [x] Padronizado

---

**Versão:** 1.0  
**Data:** 09/11/2025  
**Status:** ✅ Pronto para Referência  
**Próximos passos:** Aplicar padrão em outras páginas
