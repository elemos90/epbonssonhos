-- Dados de Exemplo para Testes
-- Escola Privada Bons Sonhos

USE epbonssonhos;

-- Avisos de Exemplo
INSERT INTO notices (title, summary, body, type, level, status, created_by, published_at) VALUES
('Início do Ano Lectivo 2024', 'Informamos que as aulas iniciam no dia 5 de Fevereiro de 2024.', 
'<p>Caros Encarregados de Educação,</p><p>Temos o prazer de anunciar que o ano lectivo de 2024 iniciará no dia <strong>5 de Fevereiro</strong>.</p><p>Pedimos que os educandos compareçam no primeiro dia munidos de todo o material escolar.</p><p>Bom ano lectivo a todos!</p>', 
'aviso', 'all', 'published', 1, NOW()),

('Reunião de Pais e Encarregados - EP1', 'Convocatória para reunião trimestral com encarregados do EP1.', 
'<p>Convocamos todos os encarregados de educação dos alunos do <strong>Ensino Primário 1º Grau</strong> para a reunião trimestral.</p><p><strong>Data:</strong> 15 de Março de 2024<br><strong>Hora:</strong> 16h00<br><strong>Local:</strong> Auditório Principal</p><p>A presença é obrigatória.</p>', 
'circular', 'EP1', 'published', 1, NOW()),

('Inscrições Abertas para 2024', 'Matrículas abertas para todos os níveis de ensino.', 
'<p>Já estão abertas as inscrições para o ano lectivo de 2024!</p><p><strong>Níveis disponíveis:</strong></p><ul><li>Pré-Escolar (3-5 anos)</li><li>Ensino Primário (1ª-7ª classe)</li><li>Ensino Secundário (8ª-12ª classe)</li></ul><p>Documentos necessários: BI do encarregado, Certidão de nascimento, Declaração da escola anterior.</p>', 
'aviso', 'all', 'published', 1, NOW());

-- Eventos de Exemplo
INSERT INTO events (title, description, starts_at, ends_at, all_day, location, category, status, created_by) VALUES
('Abertura do Ano Lectivo 2024', 'Cerimónia oficial de abertura do ano lectivo com presença de autoridades.', 
'2024-02-05 08:00:00', '2024-02-05 12:00:00', 0, 'Auditório Principal', 'institucional', 'published', 1),

('Dia Mundial da Educação', 'Actividades comemorativas do Dia Mundial da Educação.', 
'2024-01-28 00:00:00', '2024-01-28 23:59:59', 1, 'Escola', 'cultural', 'published', 1),

('Avaliação 1º Trimestre - EP1', 'Período de avaliações do primeiro trimestre para EP1.', 
'2024-04-15 07:00:00', '2024-04-26 17:00:00', 0, 'Salas de Aula', 'academico', 'published', 1),

('Dia da Criança Africana', 'Celebração do Dia da Criança Africana com actividades lúdicas.', 
'2024-06-16 08:00:00', '2024-06-16 16:00:00', 0, 'Pátio da Escola', 'cultural', 'published', 1),

('Final de Futebol Inter-Turmas', 'Grande final do campeonato de futebol entre turmas.', 
'2024-05-18 14:00:00', '2024-05-18 17:00:00', 0, 'Campo de Futebol', 'desportivo', 'published', 1);

-- Quadro de Honra - Exemplo
INSERT INTO honor_board (student_name, mask_lastname, level, class, group_code, period, year, distinction, average, consent, status, created_by, published_at) VALUES
('Ana Maria Santos', 0, 'EP1', '3ª', 'A', '1T', 2024, 'academico', 19.5, 1, 'published', 1, NOW()),
('Carlos José Muianga', 0, 'EP2', '6ª', 'B', '1T', 2024, 'academico', 18.8, 1, 'published', 1, NOW()),
('Beatriz Lopes', 0, 'ESG1', '9ª', 'A', '1T', 2024, 'academico', 19.2, 1, 'published', 1, NOW()),
('Daniel Fernando', 0, 'EP1', '5ª', 'C', '1T', 2024, 'civico', 18.0, 1, 'published', 1, NOW()),
('Eugénia Costa', 0, 'ESG2', '11ª', 'A', '1T', 2024, 'academico', 19.8, 1, 'published', 1, NOW()),
('Francisco Macamo', 0, 'EP2', '7ª', 'B', '1T', 2024, 'desporto', 17.5, 1, 'published', 1, NOW());

-- Docentes de Exemplo
INSERT INTO teachers (name, role, subjects_json, degree, bio, office_hours, email, status, created_by) VALUES
('Prof. Dr. João Matusse', 'direcao', '["Gestão Escolar"]', 'Doutorado em Ciências da Educação', 
'Diretor pedagógico com 25 anos de experiência na educação moçambicana.', 
'Segunda a Sexta: 14h-16h', 'j.matusse@epbonssonhos.co.mz', 'active', 1),

('Prof.ª Célia Vasconcelos', 'coordenacao', '["Matemática","Física"]', 'Licenciatura em Matemática e Física', 
'Coordenadora do Ensino Secundário, especialista em metodologias ativas de ensino.', 
'Terça e Quinta: 15h-17h', 'c.vasconcelos@epbonssonhos.co.mz', 'active', 1),

('Prof. Alberto Sitoe', 'docente', '["Português","Literatura"]', 'Licenciatura em Língua Portuguesa', 
'Professor de Português com foco em literatura moçambicana e africana.', 
'Quarta: 14h-16h', 'a.sitoe@epbonssonhos.co.mz', 'active', 1),

('Prof.ª Mariana Cossa', 'docente', '["Biologia","Química"]', 'Licenciatura em Ciências Biológicas', 
'Professora de Ciências com experiência em laboratório e projetos científicos.', 
'Segunda e Quarta: 15h30-17h', 'm.cossa@epbonssonhos.co.mz', 'active', 1),

('Prof. Eduardo Nhantumbo', 'docente', '["História","Geografia"]', 'Licenciatura em História e Geografia', 
'Professor de Ciências Sociais com especialização em História de Moçambique.', 
'Terça: 14h-16h', 'e.nhantumbo@epbonssonhos.co.mz', 'active', 1);

-- FAQs adicionais
INSERT INTO faqs (question, answer, category, order_position, status) VALUES
('Qual é o rácio professor/aluno?', 'Mantemos um rácio máximo de 25 alunos por turma no ensino primário e 30 no secundário, garantindo atenção individualizada.', 'pedagogico', 6, 'active'),
('A escola oferece actividades extracurriculares?', 'Sim, oferecemos futebol, basquetebol, música, artes plásticas, teatro e clube de ciências.', 'pedagogico', 7, 'active'),
('Como funciona o sistema de avaliação?', 'Seguimos o sistema nacional de avaliação trimestral com testes, trabalhos e avaliação contínua.', 'pedagogico', 8, 'active'),
('Há possibilidade de aulas de reforço?', 'Sim, oferecemos aulas de apoio pedagógico no período pós-escolar para alunos com dificuldades específicas.', 'pedagogico', 9, 'active');

-- Galeria de Exemplo
INSERT INTO galleries (title, description, images_json, category, status) VALUES
('Instalações Modernas', 'Salas de aula equipadas com recursos multimédia', 
'[{"url":"sala1.jpg","caption":"Sala EP1"},{"url":"sala2.jpg","caption":"Sala ESG"}]', 
'salas', 'active'),

('Laboratórios de Ciências', 'Laboratórios de Física, Química e Biologia totalmente equipados', 
'[{"url":"lab1.jpg","caption":"Lab. Química"},{"url":"lab2.jpg","caption":"Lab. Física"}]', 
'laboratorios', 'active'),

('Biblioteca', 'Biblioteca com mais de 5000 títulos e espaço de leitura', 
'[{"url":"biblio1.jpg","caption":"Acervo"},{"url":"biblio2.jpg","caption":"Sala de Leitura"}]', 
'biblioteca', 'active');
