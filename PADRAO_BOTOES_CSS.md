# 🎨 Padrão de Botões CSS
**Escola Privada Bons Sonhos**  
**Data:** 09/11/2025

---

## 📋 Classes de Botões Padronizadas

### 🔵 `.btn-primary` - Botão Sólido Azul

**Uso:** Ações primárias, chamadas principais

**Aparência:**
```
┌─────────────────┐
│ Ver Instalações │  ← Fundo azul, texto branco
└─────────────────┘
```

**CSS:**
```css
.btn-primary:not(.btn-outline) {
    color: #FFFFFF;
    background: #5B68F4;
}

.btn-primary:not(.btn-outline):hover {
    color: #FFFFFF;
    background: #4854D9;
}
```

**Exemplos:**
- "Ver Instalações"
- "Ver Calendário Completo"
- "Ver Programas"

---

### ⬜ `.btn-outline` - Botão com Borda

**Uso:** Ações secundárias, alternativas

**Aparência:**
```
┌─────────────────┐
│ Falar Conosco   │  ← Transparente, borda azul, texto azul
└─────────────────┘
```

**CSS:**
```css
.btn-outline {
    color: var(--primary);
    background: transparent;
    border: 2px solid var(--primary);
}

.btn-outline:hover {
    color: #FFFFFF;
    background: var(--primary);
}
```

**Exemplos:**
- "Falar Conosco"
- "Inscrever-se" (quando outline)
- Botões de cancelar

---

### 🟠 `.btn-secondary` - Botão Sólido Laranja

**Uso:** Ações secundárias destacadas

**Aparência:**
```
┌─────────────────┐
│ Ação Especial   │  ← Fundo laranja, texto branco
└─────────────────┘
```

**CSS:**
```css
.btn-secondary {
    color: #FFFFFF;
    background: var(--secondary); /* #FF6B35 */
}

.btn-secondary:hover {
    color: #FFFFFF;
    background: var(--secondary-light); /* #FF8C66 */
}
```

**Exemplos:**
- Botões de destaque especial
- Call-to-actions alternativos

---

### 🔵🟢 `.cta-btn` - Botões Flutuantes

**Uso:** Botões fixos na tela (floating)

**Classes específicas:**
- `.cta-primary` - Azul (Inscreva-se)
- `.cta-whatsapp` - Verde (WhatsApp)

**CSS:**
```css
.cta-btn {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.cta-btn:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 24px rgba(cor, 0.4);
}
```

---

## 🎯 Técnica de Especificidade

### Problema Anterior
```css
/* ❌ Muito genérico - afeta TODOS os botões */
.btn {
    color: #FFFFFF !important;
}
```

**Resultado:** Botão outline ficava com texto branco (invisível)

### Solução Aplicada
```css
/* ✅ Específico - afeta APENAS primary SEM outline */
.btn-primary:not(.btn-outline) {
    color: #FFFFFF !important;
}
```

**Resultado:** Cada tipo de botão mantém seu estilo correto

---

## 📊 Matriz de Estilos

| Classe | Fundo Normal | Texto Normal | Fundo Hover | Texto Hover |
|--------|--------------|--------------|-------------|-------------|
| `.btn-primary` | Azul (#5B68F4) | Branco | Azul escuro (#4854D9) | Branco |
| `.btn-outline` | Transparente | Azul | Azul (#5B68F4) | Branco |
| `.btn-secondary` | Laranja (#FF6B35) | Branco | Laranja claro (#FF8C66) | Branco |
| `.cta-primary` | Azul (#5B68F4) | Branco | Azul (mantém) + Flutua | Branco |
| `.cta-whatsapp` | Verde (#25D366) | Branco | Verde (mantém) + Flutua | Branco |

---

## 🔨 Como Usar

### HTML Correto

```html
<!-- ✅ Botão Primary -->
<a href="/cursos" class="btn btn-primary">Ver Programas</a>

<!-- ✅ Botão Outline -->
<a href="/contactos" class="btn btn-outline">Falar Conosco</a>

<!-- ✅ Botão Secondary -->
<button class="btn btn-secondary">Ação Especial</button>

<!-- ✅ Botão Flutuante -->
<a href="/admissoes" class="cta-btn cta-primary">
    <svg>...</svg>
    <span>Inscreva-se</span>
</a>
```

### HTML Incorreto

```html
<!-- ❌ Misturar classes conflitantes -->
<a class="btn btn-primary btn-outline">Errado</a>

<!-- ❌ Usar .btn genérico sem especificar tipo -->
<a class="btn">Incompleto</a>
```

---

## 🎨 Variações de Tamanho

### Tamanhos Disponíveis

```css
/* Padrão */
.btn {
    padding: 0.875rem 1.75rem;
    font-size: 1rem;
}

/* Grande */
.btn-large {
    padding: 1.125rem 2.25rem;
    font-size: 1.125rem;
}

/* Pequeno */
.btn-small {
    padding: 0.625rem 1.25rem;
    font-size: 0.875rem;
}
```

**Uso:**
```html
<a class="btn btn-primary btn-large">Botão Grande</a>
<a class="btn btn-outline btn-small">Botão Pequeno</a>
```

---

## 🚨 Problemas Comuns e Soluções

### 1. Texto Invisível no Hover

**Causa:** Falta de especificação de cor no estado hover

**Solução:**
```css
.btn-primary:hover {
    color: #FFFFFF !important; /* Sempre especificar */
}
```

### 2. Conflito Entre Classes

**Causa:** Usar `.btn-primary` e `.btn-outline` juntos

**Solução:** Escolher apenas uma:
```html
<!-- ✅ Correto -->
<a class="btn btn-primary">Primary</a>
<a class="btn btn-outline">Outline</a>

<!-- ❌ Errado -->
<a class="btn btn-primary btn-outline">Conflito</a>
```

### 3. Estilos Não Aplicam

**Causa:** Especificidade CSS baixa

**Solução:** Usar `:not()` ou `!important` quando necessário:
```css
.btn-primary:not(.btn-outline) {
    background: #5B68F4 !important;
}
```

---

## ✅ Checklist de Implementação

Ao adicionar um novo botão:

- [ ] Escolher classe correta (primary, outline, secondary)
- [ ] Adicionar classe base `.btn`
- [ ] Especificar tamanho se necessário (btn-large, btn-small)
- [ ] Testar estado normal
- [ ] Testar estado hover
- [ ] Testar em mobile
- [ ] Verificar contraste de cores
- [ ] Validar acessibilidade

---

## 📝 Exemplos Práticos

### Hero Section
```html
<div class="hero-buttons">
    <a href="/cursos" class="btn btn-primary btn-large">
        Ver Programas
    </a>
    <a href="/admissoes" class="btn btn-outline btn-large">
        Inscrever-se
    </a>
</div>
```

### Seção de Eventos
```html
<div class="text-center mt-4">
    <a href="/calendario" class="btn btn-primary">
        Ver Calendário Completo
    </a>
</div>
```

### CTA Section
```html
<div class="btn-group">
    <a href="/admissoes" class="btn btn-large btn-white">
        Agendar Visita
    </a>
    <a href="https://wa.me/..." class="btn btn-large btn-secondary">
        Falar no WhatsApp
    </a>
</div>
```

---

## 🔄 Manutenção

### Quando Adicionar Novo Estilo de Botão

1. **Criar classe específica:**
   ```css
   .btn-danger {
       background: #EF4444;
       color: #FFFFFF;
   }
   ```

2. **Adicionar estado hover:**
   ```css
   .btn-danger:hover {
       background: #DC2626;
       color: #FFFFFF;
   }
   ```

3. **Documentar neste arquivo**

4. **Testar em todos os navegadores**

---

## 📚 Referências

- **Arquivo CSS:** `public/assets/css/fixes-post-consolidation.css` (linhas 472-517)
- **Variáveis:** `:root` em `main-consolidated.css`
- **Exemplos:** `app/Views/home/index.php`

---

**Versão:** 1.0  
**Última atualização:** 09/11/2025  
**Status:** ✅ Padronizado
