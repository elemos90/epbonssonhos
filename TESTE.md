# ✅ Checklist de Testes - Escola Privada Bons Sonhos

## 🔧 Testes de Instalação

### XAMPP Local

- [ ] Banco de dados criado com sucesso
- [ ] Schema SQL importado sem erros
- [ ] Arquivo `.env` configurado
- [ ] Apache reiniciado sem erros
- [ ] Homepage carrega: `http://localhost/epbonssonhos/public`
- [ ] CSS e JavaScript carregam corretamente
- [ ] Sem erros no console do navegador

### Acesso Admin

- [ ] Página de login acessível: `/admin/login`
- [ ] Login com `admin@epbonssonhos.co.mz` / `admin` funciona
- [ ] Redirecionado para trocar senha no 1º login
- [ ] Dashboard carrega após trocar senha
- [ ] Menu lateral exibe todas as opções
- [ ] Logout funciona

## 📝 Testes Funcionais

### Frontend (Público)

#### Homepage
- [ ] Hero section exibe corretamente
- [ ] Cards de níveis educacionais aparecem
- [ ] Avisos recentes carregam (se houver)
- [ ] Próximos eventos aparecem (se houver)
- [ ] CTAs fixos (Inscreva-se, WhatsApp) visíveis
- [ ] Footer com dados da escola

#### Navegação
- [ ] Menu principal funciona
- [ ] Links âncora (se houver) funcionam
- [ ] Botão tema claro/escuro funciona
- [ ] Menu mobile abre/fecha
- [ ] Responsivo em celular/tablet

#### Avisos
- [ ] Listagem de avisos: `/avisos`
- [ ] Filtros funcionam (tipo, nível, classe)
- [ ] Pesquisa textual funciona
- [ ] Abrir aviso individual mostra detalhes
- [ ] Avisos expirados não aparecem

#### Calendário
- [ ] Calendário acessível: `/calendario`
- [ ] Vista mês exibe eventos
- [ ] Vista lista funciona
- [ ] Navegação entre meses
- [ ] Feriados aparecem
- [ ] Download .ics funciona

#### Quadro de Honra
- [ ] Listagem: `/quadro-honra`
- [ ] Filtros (nível, classe, período, ano) funcionam
- [ ] Máscara de apelidos (se ativada)
- [ ] Exportar CSV funciona
- [ ] Fotos carregam (se houver)

#### Oferta Educativa
- [ ] Listagem de cursos: `/cursos`
- [ ] Cards de níveis aparecem
- [ ] Detalhes do curso carregam
- [ ] Disciplinas e competências exibem

#### Docentes
- [ ] Diretório: `/docentes`
- [ ] Filtro por função funciona
- [ ] Fotos carregam
- [ ] Perfil individual abre
- [ ] Horário de atendimento visível

#### Admissões
- [ ] Formulário acessível: `/admissoes`
- [ ] Validação de campos obrigatórios
- [ ] Submissão salva no banco
- [ ] Mensagem de sucesso exibida
- [ ] Email de confirmação enviado (se configurado)

#### Contactos
- [ ] Formulário: `/contactos`
- [ ] Mapa exibe (se integrado)
- [ ] Botão WhatsApp abre app
- [ ] Mensagem predefinida aparece
- [ ] Submissão funciona

### Backend (Admin)

#### Dashboard
- [ ] Estatísticas corretas
- [ ] Avisos recentes listados
- [ ] Próximos eventos listados
- [ ] Logs recentes (Direção)

#### Gestão de Avisos
- [ ] Criar novo aviso
- [ ] Upload de anexos funciona
- [ ] Editar aviso existente
- [ ] Alterar status (draft/review/published)
- [ ] Deletar aviso (confirmação)
- [ ] Filtros na listagem

#### Gestão de Eventos
- [ ] Criar evento
- [ ] Evento de dia inteiro funciona
- [ ] Recorrência (se implementado)
- [ ] Importar CSV
- [ ] Editar/Deletar evento
- [ ] Gerar URL iCal

#### Gestão Quadro de Honra
- [ ] Adicionar estudante
- [ ] Upload de foto funciona
- [ ] Checkbox consentimento obrigatório
- [ ] Máscara individual vs global
- [ ] Importar CSV
- [ ] Editar/Deletar registo
- [ ] Exportar CSV

#### Gestão de Docentes
- [ ] Adicionar docente
- [ ] Upload de foto
- [ ] JSON de disciplinas salva
- [ ] JSON de projetos salva
- [ ] Ordem de exibição funciona
- [ ] Editar/Deletar docente

#### Gestão de Utilizadores (Direção)
- [ ] Listar utilizadores
- [ ] Criar novo utilizador
- [ ] Senha hasheada corretamente
- [ ] Forçar troca de senha funciona
- [ ] Editar utilizador
- [ ] Alterar perfil/role
- [ ] Desativar utilizador
- [ ] Não permite deletar próprio usuário

#### Configurações (Direção)
- [ ] Formulário carrega dados atuais
- [ ] Atualizar dados da escola
- [ ] Alterar cores (primária/secundária)
- [ ] Toggle máscara de apelidos
- [ ] Salvar redes sociais
- [ ] Alterações refletem no frontend

#### Logs de Auditoria (Direção)
- [ ] Logs aparecem
- [ ] Informações completas (user, ação, IP, data)
- [ ] Filtros funcionam
- [ ] Paginação (se implementada)

## 🔒 Testes de Segurança

### Autenticação
- [ ] Acesso a `/admin/*` sem login redireciona
- [ ] Senha incorreta não permite login
- [ ] Session expira após inatividade
- [ ] Logout destrói sessão
- [ ] CSRF token valida em formulários

### Autorização
- [ ] Perfil Secretaria não acessa Utilizadores
- [ ] Perfil Coordenação não acessa Configurações
- [ ] Perfil Docente tem permissões limitadas
- [ ] Acesso direto a URL bloqueado sem permissão

### Upload de Arquivos
- [ ] Apenas extensões permitidas (.jpg, .png, .pdf)
- [ ] Limite de tamanho respeitado (5MB)
- [ ] Validação de tipo MIME
- [ ] Arquivos salvos com nome único
- [ ] Diretório storage/uploads/ protegido

### SQL Injection
- [ ] Prepared statements em todas as queries
- [ ] Inputs sanitizados
- [ ] Teste: `' OR '1'='1` não funciona em login

### XSS Prevention
- [ ] Outputs escapados com htmlspecialchars
- [ ] Teste: `<script>alert('XSS')</script>` em form não executa

## 🚀 Testes de Performance

### Frontend
- [ ] Homepage carrega < 3 segundos
- [ ] Imagens com lazy loading
- [ ] CSS/JS minificados
- [ ] Cache HTTP ativo (verificar headers)
- [ ] Sem erros no Lighthouse (>80%)

### Backend
- [ ] Listagens com paginação (se muitos registos)
- [ ] Queries otimizadas (sem N+1)
- [ ] Sem memory leaks

## 📱 Testes de Responsividade

### Mobile (375px)
- [ ] Menu hamburger funciona
- [ ] Texto legível
- [ ] Botões tocáveis (min 44px)
- [ ] Formulários usáveis
- [ ] CTAs fixos não sobrepõem conteúdo

### Tablet (768px)
- [ ] Layout adapta corretamente
- [ ] Grid de cards responsivo
- [ ] Navegação adequada

### Desktop (1920px)
- [ ] Conteúdo centralizado (max-width)
- [ ] Sem espaços excessivos
- [ ] Imagens nítidas

## 🌐 Testes de Navegadores

- [ ] Chrome/Edge (Chromium)
- [ ] Firefox
- [ ] Safari (macOS/iOS)
- [ ] Opera

## ♿ Testes de Acessibilidade

- [ ] Alt text em imagens
- [ ] Labels em inputs
- [ ] Contraste AA (4.5:1)
- [ ] Navegação por teclado (Tab)
- [ ] Aria attributes (se necessário)
- [ ] Screen reader friendly

## 🔍 Testes SEO

- [ ] Sitemap.xml acessível
- [ ] Robots.txt configurado
- [ ] Meta tags presentes
- [ ] Schema.org implementado
- [ ] Open Graph tags
- [ ] URLs amigáveis
- [ ] HTTPS forçado (em produção)

## 📊 Testes de Analytics

- [ ] Google Analytics rastreia pageviews
- [ ] Eventos personalizados (se configurados)
- [ ] Conversões de formulários

## ✉️ Testes de Email

- [ ] SMTP configurado corretamente
- [ ] Email de admissão envia
- [ ] Email de notificação envia
- [ ] Emails não vão para spam
- [ ] Template responsivo

## 📦 Testes de Deploy (cPanel)

### Pré-Deploy
- [ ] Backup BD local exportado
- [ ] Arquivos compactados (ZIP)
- [ ] `.env` preparado com dados de produção

### Durante Deploy
- [ ] BD criado no cPanel
- [ ] SQL importado sem erros
- [ ] Arquivos enviados via FTP/File Manager
- [ ] Permissões ajustadas (755/775)
- [ ] `.env` editado corretamente

### Pós-Deploy
- [ ] Domínio aponta para servidor
- [ ] HTTPS ativo (SSL)
- [ ] Homepage carrega
- [ ] Admin acessível
- [ ] Todos os testes funcionais repetidos em produção

## 🐛 Logs e Debug

- [ ] Verificar `storage/logs/` sem erros críticos
- [ ] PHP errors: `display_errors = Off` em produção
- [ ] Apache error log limpo

---

## 📝 Notas

**Data dos testes:** _______________  
**Responsável:** _______________  
**Versão:** 1.0  

**Bugs encontrados:**
1. _______________________________________________
2. _______________________________________________
3. _______________________________________________

**Melhorias sugeridas:**
1. _______________________________________________
2. _______________________________________________
3. _______________________________________________
