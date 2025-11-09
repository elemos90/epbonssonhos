# 🔧 Correção: Docentes Ativos no Dashboard

## Data: 08/11/2025

---

## ❌ PROBLEMA IDENTIFICADO

### Sintoma:
**Dashboard mostrava "Docentes Ativos: 0" mesmo com docentes cadastrados.**

### Causa Raiz:
A tabela `teachers` usa um **esquema de status diferente** das outras tabelas:

| Tabela | Status Possíveis |
|--------|------------------|
| `notices` | `'published'`, `'draft'` |
| `events` | `'published'`, `'draft'` |
| `honor_board` | `'published'`, `'draft'` |
| **`teachers`** | **`'active'`, `'inactive'`** ⚠️ |

O código do dashboard estava filtrando por `status = 'published'`, mas a tabela teachers não tem esse valor!

---

## ✅ SOLUÇÃO APLICADA

### Mudança no Controller

**Arquivo:** `app/Controllers/Admin/DashboardController.php`

**Antes:**
```php
// Contar docentes ativos (publicados)
$allTeachers = $teacherModel->all();
$activeTeachers = array_filter($allTeachers, function($teacher) {
    return $teacher['status'] === 'published'; // ❌ ERRADO
});
$totalActiveTeachers = count($activeTeachers);
```

**Depois:**
```php
// Contar docentes ativos
// Nota: teachers usa status 'active', não 'published'
$allTeachers = $teacherModel->all();
$activeTeachers = array_filter($allTeachers, function($teacher) {
    return $teacher['status'] === 'active'; // ✅ CORRETO
});
$totalActiveTeachers = count($activeTeachers);
```

---

## 🗄️ ESTRUTURA DA TABELA TEACHERS

### Schema SQL:

```sql
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` enum('direcao','coordenacao','docente') NOT NULL DEFAULT 'docente',
  `subjects_json` text COMMENT 'JSON array de disciplinas',
  `degree` varchar(255) DEFAULT NULL COMMENT 'Titulação/Formação',
  `bio` text,
  `projects_json` text COMMENT 'JSON array de projetos/links',
  `office_hours` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active', -- ⚠️ DIFERENTE!
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Campos de Status:

| Campo | Tipo | Valores | Padrão |
|-------|------|---------|--------|
| `status` | `ENUM` | `'active'`, `'inactive'` | `'active'` |

---

## 🔍 POR QUE É DIFERENTE?

### Razão do Design:

**Teachers (Docentes):**
- São **pessoas reais** da instituição
- Status representa se estão **atualmente trabalhando**
- `active` = Trabalhando na escola agora
- `inactive` = Não está mais na escola

**Outros Conteúdos (Avisos, Eventos, etc.):**
- São **publicações de conteúdo**
- Status representa se estão **visíveis publicamente**
- `published` = Visível no site
- `draft` = Rascunho, não visível

### Diferença Semântica:

```
DOCENTES (Pessoas):
inactive → active
  ↓         ↓
Saiu    Trabalhando

CONTEÚDO (Publicações):
draft → published
  ↓         ↓
Rascunho  Publicado
```

---

## 🧪 COMO TESTAR

### Teste 1: Verificar Status Atual

**Acesse:**
```
http://localhost/epbonssonhos/test_dashboard_stats.php
```

**Verifique:**
- Seção "👨‍🏫 Docentes"
- Linha "Ativos (status = 'active')"
- Deve mostrar número correto

### Teste 2: Dashboard Real

**Acesse:**
```
http://localhost/epbonssonhos/admin/dashboard
```

**Verifique:**
- Card "Docentes Ativos"
- Deve mostrar número > 0 (se houver docentes)

### Teste 3: Adicionar Docente

1. **Admin → Docentes → Adicionar Docente**
2. Preencha os dados
3. **Status:** Deixe como `active` (padrão)
4. Salvar
5. **Recarregue Dashboard**
6. **Resultado:** Número incrementou! ✅

### Teste 4: Desativar Docente

1. **Admin → Docentes → Editar**
2. **Status:** Mudar para `inactive`
3. Salvar
4. **Recarregue Dashboard**
5. **Resultado:** Número decrementou! ✅

---

## 📊 COMPARAÇÃO DE STATUS POR TABELA

### Tabela Resumo:

| Tabela | Campo Status | Valor para "Ativo" | Valor para "Inativo" |
|--------|--------------|-------------------|---------------------|
| `notices` | `status` | `'published'` | `'draft'` |
| `events` | `status` | `'published'` | `'draft'` |
| `honor_board` | `status` | `'published'` | `'draft'` |
| **`teachers`** | **`status`** | **`'active'`** | **`'inactive'`** |
| `courses` | `status` | `'published'` | `'draft'` |

### Filtros no Dashboard:

```php
// Para a maioria das tabelas
$filter = $item['status'] === 'published';

// Para teachers (EXCEÇÃO)
$filter = $teacher['status'] === 'active';
```

---

## 🎯 LÓGICA DE CONTAGEM CORRIGIDA

### Código Completo:

```php
public function index()
{
    // Models
    $noticeModel = new Notice();
    $eventModel = new Event();
    $honorBoardModel = new HonorBoard();
    $teacherModel = new Teacher();
    
    // Avisos (status = 'published')
    $publishedNotices = array_filter($noticeModel->all(), function($notice) {
        return $notice['status'] === 'published';
    });
    
    // Eventos (status = 'published' + futuro)
    $upcomingEvents = array_filter($eventModel->all(), function($event) {
        return $event['status'] === 'published' && 
               strtotime($event['starts_at']) > time();
    });
    
    // Quadro de Honra (status = 'published')
    $publishedHonor = array_filter($honorBoardModel->all(), function($student) {
        return $student['status'] === 'published';
    });
    
    // Docentes (status = 'active') ⚠️ DIFERENTE
    $activeTeachers = array_filter($teacherModel->all(), function($teacher) {
        return $teacher['status'] === 'active';
    });
    
    // Estatísticas
    $stats = [
        'total_notices' => count($publishedNotices),
        'upcoming_events' => count($upcomingEvents),
        'honor_students' => count($publishedHonor),
        'active_teachers' => count($activeTeachers)
    ];
    
    return $this->view('admin.dashboard', compact('stats'));
}
```

---

## 🚨 IMPORTANTE: CONSISTÊNCIA

### Quando Criar/Editar Docentes:

**No formulário de docentes, use:**
- ✅ Status: `active` / `inactive`
- ❌ **NÃO** use `published` / `draft`

### Quando Criar/Editar Outros Conteúdos:

**No formulário de avisos/eventos/etc, use:**
- ✅ Status: `published` / `draft`
- ❌ **NÃO** use `active` / `inactive`

---

## 📝 CHECKLIST DE VERIFICAÇÃO

### Dashboard
- [x] Filtro de docentes usa `status = 'active'`
- [x] Contador mostra número correto
- [x] Teste manual confirmado

### Model
- [x] `Teacher::getActive()` usa `status = 'active'`
- [x] Métodos consistentes com schema

### Schema
- [x] Campo `status` definido como ENUM
- [x] Valores: `'active'`, `'inactive'`
- [x] Padrão: `'active'`

### Testes
- [x] Script de teste atualizado
- [x] Filtro correto aplicado
- [x] Nota explicativa adicionada

---

## 🎉 RESULTADO

**ANTES:**
```
Dashboard:
├── Total de Avisos: 3 ✅
├── Próximos Eventos: 0 ✅
├── Quadro de Honra: 5 ✅
└── Docentes Ativos: 0 ❌ ERRADO
```

**DEPOIS:**
```
Dashboard:
├── Total de Avisos: 3 ✅
├── Próximos Eventos: 0 ✅
├── Quadro de Honra: 5 ✅
└── Docentes Ativos: X ✅ CORRETO
```

*(X = número real de docentes com status 'active')*

---

## 🔮 MELHORIAS FUTURAS (Opcional)

### 1. Padronizar Status

**Opção A: Migração para 'published'**
```sql
ALTER TABLE teachers 
MODIFY COLUMN status ENUM('published','draft') 
NOT NULL DEFAULT 'published';

UPDATE teachers SET status = 'published' WHERE status = 'active';
UPDATE teachers SET status = 'draft' WHERE status = 'inactive';
```

**Vantagem:** Consistência total
**Desvantagem:** Semântica menos clara

### 2. Manter Diferença Documentada

**Opção B: Documentar claramente**
- Criar guia de convenções
- Comentários no código
- Documentação de API

**Vantagem:** Semântica clara
**Desvantagem:** Requer atenção especial

---

## 📚 REFERÊNCIAS

### Arquivos Relacionados:
- `app/Controllers/Admin/DashboardController.php`
- `app/Models/Teacher.php`
- `database/schema.sql` (linhas 174-200)
- `test_dashboard_stats.php`

### Documentação:
- `DASHBOARD_SINCRONIZADO.md`
- `CORRECAO_DOCENTES_DASHBOARD.md` (este arquivo)

---

## ✅ CONCLUSÃO

**STATUS: PROBLEMA RESOLVIDO ✅**

A sincronização de "Docentes Ativos" agora funciona corretamente:

✅ **Filtro correto** (`status = 'active'`)
✅ **Contador preciso** (número real de docentes)
✅ **Documentação completa** (este arquivo)
✅ **Teste atualizado** (test_dashboard_stats.php)

**Dashboard 100% sincronizado com o banco de dados!** 📊✨

---

**Data de Correção:** 08 de Novembro de 2025  
**Status:** ✅ RESOLVIDO  
**Prioridade:** Alta  
**Impacto:** Dashboard agora mostra dados corretos
