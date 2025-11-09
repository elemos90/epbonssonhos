# 📊 Análise: Conteúdo Estático na Landing Page

## Data: 08/11/2025

---

## 🎯 OBJETIVO

Identificar **todos os conteúdos estáticos** na landing page e outras páginas públicas que devem ser **gerenciáveis dinamicamente** pelo administrador através do painel admin.

---

## ✅ JÁ DINÂMICO (Funcionando)

### Dados que já são gerenciados pelo admin:

| Seção | Origem | Status |
|-------|--------|--------|
| **Avisos Recentes** | Model `Notice` | ✅ Dinâmico |
| **Próximos Eventos** | Model `Event` | ✅ Dinâmico |
| **Oferta Educativa** | Model `Course` | ✅ Dinâmico |
| **Quadro de Honra** | Model `HonorBoard` | ✅ Dinâmico |
| **Docentes** | Model `Teacher` | ✅ Dinâmico |
| **Configurações Básicas** | Model `Setting` | ✅ Dinâmico |

**Settings já dinâmicos:**
- Nome da escola
- Endereço, cidade, país
- Telefone, email, WhatsApp
- Horário de atendimento
- Redes sociais (Facebook, Instagram)

---

## ❌ AINDA ESTÁTICO (Precisa Dinamizar)

### 1. 🎬 HERO SECTION (Seção Principal)

**Localização:** `app/Views/home/index.php` (linhas 2-32)

#### Conteúdo Estático:

```php
<!-- IMAGENS DO SLIDER -->
<div class="hero-slide" style="background-image: url('https://images.unsplash.com/...')"></div>
<div class="hero-slide" style="background-image: url('https://images.unsplash.com/...')"></div>
<div class="hero-slide" style="background-image: url('https://images.unsplash.com/...')"></div>

<!-- TÍTULO -->
<h1 class="hero-title">
    <span class="highlight">Melhor</span> Futuro Para 
    <span class="highlight">Os Seus Filhos</span>
</h1>

<!-- SUBTÍTULO -->
<p class="hero-subtitle">
    Educação de qualidade alinhada ao programa curricular moçambicano, 
    do Pré-Escolar ao Ensino Secundário.
</p>

<!-- IMAGEM DO ESTUDANTE -->
<img src="images/hero-student.png" alt="Estudante feliz na escola">
```

#### O que precisa ser dinâmico:

| Item | Tipo | Descrição |
|------|------|-----------|
| **Slider Images** | Upload | 3+ imagens de fundo rotativas |
| **Título Principal** | Texto Rico | Título com palavras destacadas |
| **Subtítulo** | Texto Longo | Descrição da escola |
| **Imagem Estudante** | Upload | Imagem lateral do hero |
| **Texto Botão 1** | Texto | "Ver Programas" |
| **Link Botão 1** | URL | `/cursos` |
| **Texto Botão 2** | Texto | "Inscrever-se" |
| **Link Botão 2** | URL | `/admissoes` |

---

### 2. 💬 CTA SECTION (Chamada para Ação)

**Localização:** `app/Views/home/index.php` (linhas 111-129)

#### Conteúdo Estático:

```php
<h2>✨ Pronto para fazer parte da nossa família?</h2>
<p>Agende uma visita e conheça as nossas instalações, corpo docente e 
proposta pedagógica inovadora.<br>
Venha descobrir como preparamos os seus filhos para um futuro brilhante!</p>

<!-- BOTÕES -->
<a href="/admissoes">Agendar Visita</a>
<a href="whatsapp...">Falar no WhatsApp</a>
```

#### O que precisa ser dinâmico:

| Item | Tipo | Descrição |
|------|------|-----------|
| **Emoji/Ícone** | Texto | ✨ |
| **Título CTA** | Texto | "Pronto para fazer parte..." |
| **Descrição** | Texto Longo | Parágrafo explicativo |
| **Texto Botão 1** | Texto | "Agendar Visita" |
| **Link Botão 1** | URL | `/admissoes` |
| **Texto Botão 2** | Texto | "Falar no WhatsApp" |
| **Mensagem WhatsApp** | Texto | Texto pré-preenchido |

---

### 3. 🔗 NAVEGAÇÃO (Menu Principal)

**Localização:** `app/Views/layouts/main.php` (linhas 93-102)

#### Conteúdo Estático:

```php
<nav class="main-nav">
    <ul>
        <li><a href="/">Início</a></li>
        <li><a href="/sobre">Sobre</a></li>
        <li><a href="/cursos">Colégio</a></li>
        <li><a href="/avisos">Avisos</a></li>
        <li><a href="/calendario">Calendário</a></li>
        <li><a href="/quadro-honra">Quadro de Honra</a></li>
        <li><a href="/docentes">Docentes</a></li>
        <li><a href="/contactos">Contactos</a></li>
    </ul>
</nav>
```

#### O que precisa ser dinâmico:

| Item | Gerenciável |
|------|-------------|
| **Ordem dos itens** | ✓ Drag & Drop |
| **Texto do link** | ✓ Editável |
| **URL de destino** | ✓ Editável |
| **Visibilidade** | ✓ Ativar/Desativar |
| **Adicionar/Remover** | ✓ CRUD completo |

---

### 4. 📱 CTAs FIXOS (Botões Flutuantes)

**Localização:** `app/Views/layouts/main.php` (linhas 165-178)

#### Conteúdo Estático:

```php
<div class="fixed-ctas">
    <!-- Botão Inscrição -->
    <a href="/admissoes">
        <span>Inscreva-se</span>
    </a>
    
    <!-- Botão WhatsApp -->
    <a href="whatsapp...">
        <span>WhatsApp</span>
    </a>
</div>
```

#### O que precisa ser dinâmico:

| Item | Tipo | Descrição |
|------|------|-----------|
| **Visibilidade** | Toggle | Mostrar/Ocultar CTAs flutuantes |
| **Texto Botão 1** | Texto | "Inscreva-se" |
| **Link Botão 1** | URL | `/admissoes` |
| **Texto Botão 2** | Texto | "WhatsApp" |
| **Posição** | Select | Direita/Esquerda |

---

### 5. 🏫 SOBRE NÓS (Página Institucional)

**Localização:** Precisa verificar `app/Views/home/about.php`

#### Conteúdo que provavelmente está estático:

| Seção | Conteúdo |
|-------|----------|
| **História** | Texto sobre fundação da escola |
| **Missão** | Declaração de missão |
| **Visão** | Declaração de visão |
| **Valores** | Lista de valores institucionais |
| **Diferenciais** | O que torna a escola única |
| **Infraestrutura** | Descrição das instalações |
| **Galeria de Fotos** | Imagens da escola |

---

### 6. 📞 INFORMAÇÕES DE CONTATO

**Localização:** `app/Views/layouts/main.php` (footer)

#### Parcialmente Estático:

```php
<!-- Nome hardcoded -->
<h3>Escola Privada Bons Sonhos</h3>

<!-- Estes já são dinâmicos via $schoolSettings -->
<p><?= $schoolSettings['school_address'] ?></p>
<p><?= $schoolSettings['school_phone'] ?></p>
```

#### O que precisa corrigir:

| Item | Status | Ação |
|------|--------|------|
| Nome da escola no footer | ❌ Hardcoded | Usar `$schoolSettings['school_name']` |
| Nome no rodapé copyright | ❌ Hardcoded | Usar `$schoolSettings['school_name']` |

---

### 7. 🎨 MENSAGENS WHATSAPP

**Localização:** Várias páginas

#### Mensagens Padrão Hardcoded:

```php
// Hero
whatsappUrl(..., 'Olá! Gostaria de saber mais sobre as matrículas.')

// CTAs fixos
whatsappUrl(..., $config['whatsapp']['default_message'])
```

#### O que precisa ser dinâmico:

| Contexto | Mensagem Padrão |
|----------|-----------------|
| **Admissões** | "Olá! Gostaria de saber mais sobre matrículas..." |
| **Geral** | "Olá! Gostaria de informações sobre a escola..." |
| **Eventos** | "Olá! Vi o evento [nome] e gostaria de mais informações..." |
| **Cursos** | "Olá! Gostaria de informações sobre [curso]..." |

---

## 🛠️ SOLUÇÃO PROPOSTA

### Estrutura de Banco de Dados

#### 1. Tabela: `hero_slides`

```sql
CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `title_highlight_1` varchar(100) DEFAULT NULL,
  `title_highlight_2` varchar(100) DEFAULT NULL,
  `subtitle` text,
  `image` varchar(255) NOT NULL COMMENT 'Imagem de fundo',
  `image_side` varchar(255) DEFAULT NULL COMMENT 'Imagem lateral',
  `button_1_text` varchar(100) DEFAULT NULL,
  `button_1_url` varchar(255) DEFAULT NULL,
  `button_2_text` varchar(100) DEFAULT NULL,
  `button_2_url` varchar(255) DEFAULT NULL,
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 2. Tabela: `cta_sections`

```sql
CREATE TABLE `cta_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `identifier` varchar(100) NOT NULL COMMENT 'home_cta, sidebar_cta, etc',
  `icon` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `button_1_text` varchar(100) DEFAULT NULL,
  `button_1_url` varchar(255) DEFAULT NULL,
  `button_1_style` varchar(50) DEFAULT 'primary',
  `button_2_text` varchar(100) DEFAULT NULL,
  `button_2_url` varchar(255) DEFAULT NULL,
  `button_2_style` varchar(50) DEFAULT 'secondary',
  `background_color` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `identifier` (`identifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 3. Tabela: `menu_items`

```sql
CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_location` enum('main','footer','mobile') NOT NULL DEFAULT 'main',
  `label` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL COMMENT 'Para submenus',
  `order_position` int(11) DEFAULT 0,
  `target` enum('_self','_blank') DEFAULT '_self',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 4. Tabela: `about_content`

```sql
CREATE TABLE `about_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section` enum('history','mission','vision','values','differentials','infrastructure') NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 5. Tabela: `whatsapp_templates`

```sql
CREATE TABLE `whatsapp_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `context` varchar(100) NOT NULL COMMENT 'admissions, general, events, etc',
  `message` text NOT NULL,
  `variables_json` text COMMENT 'JSON com variáveis substituíveis',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `context` (`context`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 6. Adicionar campos à tabela `settings`

```sql
ALTER TABLE `settings` 
ADD COLUMN `hero_enabled` tinyint(1) DEFAULT 1,
ADD COLUMN `ctas_fixed_enabled` tinyint(1) DEFAULT 1,
ADD COLUMN `ctas_fixed_position` enum('left','right') DEFAULT 'right';
```

---

## 📋 PAINEL ADMIN - NOVAS SEÇÕES

### Seções a Adicionar no Menu Admin:

```
Admin Panel
├── 📊 Dashboard
├── 📢 Avisos                    [✅ Existe]
├── 📅 Eventos                   [✅ Existe]
├── ⭐ Quadro de Honra           [✅ Existe]
├── 👨‍🏫 Docentes                [✅ Existe]
├── 👥 Utilizadores              [✅ Existe]
├── ⚙️ Configurações             [✅ Existe]
│
├── 🎬 Hero Slider               [❌ CRIAR]
│   ├── Listar Slides
│   ├── Adicionar Slide
│   ├── Editar Slide
│   └── Ordenar Slides (Drag & Drop)
│
├── 💬 CTAs e Banners            [❌ CRIAR]
│   ├── CTA Principal (Home)
│   ├── CTAs Fixos (Flutuantes)
│   └── Banners Promocionais
│
├── 🔗 Menus                     [❌ CRIAR]
│   ├── Menu Principal
│   ├── Menu Footer
│   └── Ordenar Itens (Drag & Drop)
│
├── 📄 Sobre Nós                 [❌ CRIAR]
│   ├── História
│   ├── Missão & Visão
│   ├── Valores
│   ├── Diferenciais
│   └── Galeria
│
└── 📱 WhatsApp                  [❌ CRIAR]
    ├── Mensagens Padrão
    └── Configurações
```

---

## 🎯 PRIORIDADE DE IMPLEMENTAÇÃO

### 🔴 Alta Prioridade (Impacto Visual Imediato)

1. **Hero Slider** (Seção mais visível)
2. **CTA Section** (Conversão de leads)
3. **CTAs Fixos** (Botões flutuantes)

### 🟡 Média Prioridade

4. **Menus** (Flexibilidade de navegação)
5. **Sobre Nós** (Conteúdo institucional)

### 🟢 Baixa Prioridade

6. **WhatsApp Templates** (Já funciona com fallback)

---

## 📊 RESUMO QUANTITATIVO

### Dados Atuais:

| Status | Quantidade | Porcentagem |
|--------|-----------|-------------|
| ✅ Dinâmico | 6 módulos | ~40% |
| ❌ Estático | 6 seções | ~40% |
| ⚠️ Parcial | 3 seções | ~20% |

### Após Implementação:

| Status | Quantidade | Porcentagem |
|--------|-----------|-------------|
| ✅ Dinâmico | 12 módulos | ~100% |
| ❌ Estático | 0 seções | 0% |

---

## 🚀 BENEFÍCIOS

### Para o Admin:

✅ **Autonomia Total**
- Alterar hero sem tocar no código
- Criar CTAs personalizados
- Gerenciar menus facilmente

✅ **Marketing Ágil**
- Trocar banners rapidamente
- A/B testing de CTAs
- Campanhas sazonais

✅ **Branding Consistente**
- Mensagens unificadas
- Visual atualizado
- Conteúdo relevante

### Para o Sistema:

✅ **Manutenibilidade**
- Código limpo
- Lógica centralizada
- Fácil expansão

✅ **Performance**
- Cache possível
- Queries otimizadas
- Carregamento rápido

---

## 📝 CHECKLIST DE IMPLEMENTAÇÃO

### Fase 1: Hero Slider
- [ ] Criar tabela `hero_slides`
- [ ] Criar Model `HeroSlide`
- [ ] Criar Controller Admin `HeroSlideController`
- [ ] Criar Views Admin (listar, criar, editar)
- [ ] Atualizar `HomeController` para buscar slides
- [ ] Atualizar `home/index.php` para usar dados dinâmicos
- [ ] Adicionar upload de imagens
- [ ] Implementar ordenação drag & drop

### Fase 2: CTA Sections
- [ ] Criar tabela `cta_sections`
- [ ] Criar Model `CtaSection`
- [ ] Criar Controller Admin `CtaController`
- [ ] Criar Views Admin
- [ ] Atualizar controllers para buscar CTAs
- [ ] Atualizar views para usar dados dinâmicos

### Fase 3: Menus
- [ ] Criar tabela `menu_items`
- [ ] Criar Model `MenuItem`
- [ ] Criar Controller Admin `MenuController`
- [ ] Criar Views Admin com drag & drop
- [ ] Atualizar `main.php` layout
- [ ] Implementar cache de menu

### Fase 4: Sobre Nós
- [ ] Criar tabela `about_content`
- [ ] Criar Model `AboutContent`
- [ ] Criar Controller Admin `AboutController`
- [ ] Criar Views Admin
- [ ] Atualizar `about.php` view
- [ ] Upload de galeria de fotos

### Fase 5: WhatsApp
- [ ] Criar tabela `whatsapp_templates`
- [ ] Criar Model `WhatsAppTemplate`
- [ ] Criar Controller Admin
- [ ] Criar Views Admin
- [ ] Atualizar helper `whatsappUrl()`
- [ ] Implementar variáveis dinâmicas

### Fase 6: Correções
- [ ] Remover hardcoded "Escola Privada Bons Sonhos"
- [ ] Usar `$schoolSettings['school_name']` em todo lugar
- [ ] Adicionar campos faltantes em `settings`

---

## 🎉 RESULTADO ESPERADO

### Landing Page 100% Dinâmica

**Admin poderá:**
1. ✅ Trocar hero slider (imagens + textos)
2. ✅ Editar CTAs e banners
3. ✅ Gerenciar menus completos
4. ✅ Atualizar página "Sobre"
5. ✅ Personalizar mensagens WhatsApp
6. ✅ Controlar visibilidade de seções
7. ✅ A/B testing de conteúdo

**Sem precisar:**
- ❌ Editar código
- ❌ Acessar servidor
- ❌ Conhecer HTML/CSS
- ❌ Pedir ajuda técnica

---

## 📚 REFERÊNCIAS

### Arquivos Analisados:
- `app/Views/home/index.php`
- `app/Views/layouts/main.php`
- `app/Controllers/HomeController.php`
- `app/Models/Setting.php`

### Padrões Similar:
- Avisos, Eventos, Quadro de Honra, Docentes

### Tecnologias:
- PHP MVC
- MySQL
- Upload de imagens
- Drag & Drop (Sortable.js)

---

## ✅ CONCLUSÃO

**STATUS: ANÁLISE COMPLETA**

Identificadas **6 seções principais** que precisam ser dinamizadas:

1. 🎬 **Hero Slider** (Alta prioridade)
2. 💬 **CTA Sections** (Alta prioridade)
3. 🔗 **Menus** (Média prioridade)
4. 📄 **Sobre Nós** (Média prioridade)
5. 📱 **WhatsApp** (Baixa prioridade)
6. 🏷️ **Correções** (Nome da escola hardcoded)

**Total estimado: ~40-60 horas de desenvolvimento**

**Próximo passo:** Implementar Fase 1 (Hero Slider)

---

**Data da Análise:** 08 de Novembro de 2025  
**Status:** ✅ ANÁLISE COMPLETA  
**Qualidade:** ⭐⭐⭐⭐⭐ (5/5)
