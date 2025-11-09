# 📚 Como Usar o Sistema - Guia Completo

## 🎯 Visão Geral

Este sistema é uma landing page completa para a Escola Privada Bons Sonhos, com frontend público e painel administrativo para gestão de conteúdos.

## 👥 Utilizadores e Permissões

### Perfis Disponíveis

| Perfil | Papel | Permissões |
|--------|-------|-----------|
| **Direção** | Administrador Escolar | Acesso total: gerir utilizadores, configurações, aprovar publicações, logs |
| **Coordenação** | Editor | Criar/editar/publicar avisos, eventos, mural, docentes, cursos |
| **Secretaria** | Autor-Revisão | Criar/editar avisos e eventos, submeter para revisão |
| **Docente** | Colaborador | Submeter notícias/projetos (rascunho) |

### Workflow Editorial

```
Rascunho (draft) → Revisão (review) → Publicado (published)
```

**Secretaria:** Cria conteúdo → submete para revisão  
**Coordenação:** Revisa → publica  
**Direção:** Pode realizar todas as ações

## 📋 Funcionalidades Principais

### 1. Avisos e Circulares (Vitrine)

**Criar Aviso:**
1. Admin → Avisos → Novo Aviso
2. Preencher:
   - Título (obrigatório)
   - Resumo (exibido no card)
   - Corpo (conteúdo completo)
   - Tipo: Aviso | Circular | Evento
   - Nível: Pre, EP1, EP2, ESG1, ESG2, ou "Todos"
   - Classe: 1ª, 2ª, 3ª... ou "Todas"
   - Turma: A, B, C... ou "Todas"
   - Data de Expiração (opcional)
   - Anexos (PDF, imagens)
3. Status: Rascunho | Revisão | Publicado
4. Salvar

**Filtros no Frontend:**
- Por tipo (aviso/circular/evento)
- Por nível educacional
- Por classe
- Pesquisa textual

**Expiração Automática:**
Avisos com data de expiração passada são ocultados automaticamente.

### 2. Calendário Académico

**Adicionar Evento:**
1. Admin → Eventos → Novo Evento
2. Preencher:
   - Título
   - Descrição
   - Data/Hora Início
   - Data/Hora Fim
   - Dia inteiro? (checkbox)
   - Local
   - Categoria: Académico | Cultural | Desportivo | Institucional | Feriado
   - Tags (separadas por vírgula)
   - Anexos
3. Publicar

**Funcionalidades Especiais:**
- Vista Mês e Lista
- Exportar evento individual (.ics)
- Subscrição Google Calendar
- Feriados nacionais pré-carregados
- Dias comemorativos educacionais

**Importar Eventos CSV:**
```csv
titulo,descricao,data_inicio,data_fim,local,categoria
"Início do Ano Lectivo","Abertura solene",2024-02-05 08:00,2024-02-05 12:00,"Auditório","academico"
```

### 3. Quadro de Honra (Mural)

**Adicionar Estudante:**
1. Admin → Quadro de Honra → Novo Registo
2. Preencher:
   - Nome do Estudante
   - Mascarar Apelido? (individual)
   - Nível (Pre, EP1, EP2, ESG1, ESG2)
   - Classe (1ª, 2ª, 3ª...)
   - Turma (A, B, C...)
   - Período: 1T | 2T | 3T | ANUAL
   - Ano: 2024
   - Distinção: Académico | Cívico | Desporto | Artes
   - Média/Classificação (0-20)
   - Foto (opcional)
   - Consentimento dos pais (checkbox obrigatório)
3. Publicar

**Configuração Global:**
- Admin → Configurações → "Mascarar apelidos no Mural"
- Se ativado: todos os apelidos aparecem como "João S***"

**Exportar:**
- CSV: Admin → Quadro de Honra → Exportar CSV
- Filtros antes de exportar: nível, classe, período, ano

**Importar CSV:**
```csv
nome,nivel,classe,turma,periodo,ano,distincao,media,consentimento
"Maria Silva Santos",EP1,3ª,A,1T,2024,academico,18.5,1
```

### 4. Corpo Docente

**Adicionar Docente:**
1. Admin → Docentes → Novo Docente
2. Preencher:
   - Nome completo
   - Função: Direção | Coordenação | Docente
   - Disciplinas (JSON array): `["Matemática", "Física"]`
   - Titulação: "Licenciatura em..."
   - Biografia
   - Projetos/Links (JSON): `[{"nome":"Projeto X", "url":"https://..."}]`
   - Horário de atendimento: "Terça 14h-16h"
   - Foto
   - Email
   - Telefone
3. Ordem de exibição (número)
4. Publicar

**Filtros Frontend:**
- Por função (direção/coordenação/docente)
- Por disciplina

### 5. Oferta Educativa (Cursos)

Os cursos vêm pré-cadastrados conforme currículo moçambicano:

**Editar Curso:**
1. Admin → Oferta Educativa → Editar [Nível]
2. Alterar:
   - Descrição
   - Disciplinas nucleares (JSON array)
   - Competências desenvolvidas (JSON array)
   - Turnos/horários (JSON)
   - Documentos (JSON - links para PDFs)
   - Imagem ilustrativa
3. Salvar

### 6. Admissões

**Gerir Pedidos:**
1. Admin → Admissões
2. Visualizar lista de pedidos
3. Abrir pedido individual:
   - Nome do educando
   - Data de nascimento
   - Nome do encarregado
   - Contactos
   - Nível/classe pretendida
   - Mensagem
4. Atualizar status:
   - Pendente
   - Contactado
   - Inscrito
   - Rejeitado
5. Adicionar notas internas

**Formulário Frontend:**
Público acede via `/admissoes`, preenche e envia.

### 7. Configurações da Escola

**Admin → Configurações** (apenas Direção):

**Dados Institucionais:**
- Nome da escola
- Email
- Telefone
- WhatsApp
- Endereço completo
- NUIT

**Identidade Visual:**
- Cor Primária (hex: #2563eb)
- Cor Secundária (hex: #f59e0b)

**Privacidade:**
- Mascarar apelidos no Mural (global)
- Texto de consentimento

**Redes Sociais:**
- Facebook URL
- Instagram URL
- Twitter URL
- YouTube URL
- LinkedIn URL

**Horário de Funcionamento:**
```
Segunda a Sexta: 07h00 - 17h00
Sábado: 08h00 - 12h00
```

### 8. Utilizadores (Direção)

**Criar Utilizador:**
1. Admin → Utilizadores → Novo
2. Nome, Email, Senha
3. Perfil (Direção/Coordenação/Secretaria/Docente)
4. Status (Ativo/Inativo)
5. Forçar troca de senha no 1º login? (checkbox)
6. Salvar

**Editar/Desativar:**
- Alterar dados
- Redefinir senha
- Desativar conta (não deleta, apenas bloqueia acesso)

### 9. Logs de Auditoria (Direção)

**Visualizar:**
Admin → Logs

**Informações registadas:**
- Utilizador
- Ação (created, updated, deleted, published, login, logout)
- Tabela afetada
- ID do registo
- Descrição
- IP
- User Agent
- Data/hora

## 🎨 Personalização Frontend

### Alterar Cores

**Via Admin:**
Configurações → Cores → Salvar

**Via CSS:**
Editar `public/assets/css/main.css`:
```css
:root {
    --primary: #SUA_COR_PRIMARIA;
    --secondary: #SUA_COR_SECUNDARIA;
}
```

### Adicionar Seção Personalizada

1. Criar view: `app/Views/custom/secao.php`
2. Criar rota: `routes/web.php`
```php
$router->get('minha-secao', 'CustomController@secao');
```
3. Criar controller: `app/Controllers/CustomController.php`

### Alterar Imagens

**Logo:**
`public/assets/images/logo.png` (200x80px, PNG transparente)

**Hero:**
`public/assets/images/hero-student.png`

**Favicon:**
`public/assets/images/favicon.png` (32x32px)

## 📧 Notificações por Email

**Configurar SMTP:**

`.env`:
```env
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=seuemail@gmail.com
SMTP_PASS=sua_app_password
```

**Gmail App Password:**
1. Google Account → Segurança
2. Verificação em 2 etapas (ativar)
3. Senhas de app → Gerar
4. Copiar senha gerada para `.env`

**Eventos que geram email:**
- Novo pedido de admissão
- Aviso submetido para revisão
- Conteúdo publicado (notifica autor)

## 🔍 SEO e Google Analytics

### Google Analytics GA4

1. Criar propriedade GA4
2. Copiar ID: `G-XXXXXXXXXX`
3. Adicionar ao `.env`:
```env
GA4_MEASUREMENT_ID=G-XXXXXXXXXX
```

### Sitemap

Acessível automaticamente em:
`https://seudominio.co.mz/sitemap.xml`

Enviar ao Google Search Console.

### Schema.org

Marcação estruturada já implementada:
- Organization (School)
- Events
- Person (Teachers)

## 🛠️ Manutenção

### Backup Regular

**Banco de Dados:**
```
phpMyAdmin → Export → SQL → Go
Guardar: backup_YYYYMMDD.sql
```

**Arquivos:**
```
Compactar: storage/uploads/
Baixar via FTP/File Manager
```

**Frequência recomendada:** Semanal

### Limpar Cache

```
storage/cache/ → Deletar conteúdo
```

### Verificar Logs

```
storage/logs/ → Revisar erros
Admin → Logs → Atividade suspeita
```

### Atualizar Feriados

Editar: `app/Helpers/functions.php`
Função: `getMozambiqueHolidays($year)`

## 🆘 Troubleshooting

### "Página não encontrada" (404)

- Verificar `.htaccess` em `/public/`
- Confirmar `mod_rewrite` ativado no Apache
- Limpar cache do navegador

### Upload não funciona

- Verificar permissões: `storage/uploads/` → 775
- Confirmar limite PHP: `upload_max_filesize = 10M` em `php.ini`
- Checar tipos permitidos no `.env`

### Email não envia

- Confirmar credenciais SMTP no `.env`
- Testar conexão: `telnet smtp.gmail.com 587`
- Verificar app password (Gmail)

### CSS/JS não carrega

- Verificar `APP_URL` no `.env`
- Limpar cache: Ctrl+Shift+Delete
- Confirmar arquivos em `public/assets/`

## 📞 Suporte

Email: egaslemos@gmail.com  
WhatsApp: +258 87 912 8683

---

**Última atualização:** Novembro 2024
