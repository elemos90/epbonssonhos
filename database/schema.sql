-- Escola Privada Bons Sonhos - Schema MySQL
-- UTF-8 / utf8mb4_unicode_ci

SET NAMES utf8mb4;
SET time_zone = '+02:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS `epbonssonhos` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `epbonssonhos`;

-- ====================================
-- Tabela: settings (Configurações da Escola)
-- ====================================
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Configurações padrão
INSERT INTO `settings` (`key`, `value`) VALUES
('school_name', 'Escola Privada Bons Sonhos'),
('school_email', 'egaslemos@gmail.com'),
('school_phone', '+258 87 912 8683'),
('school_whatsapp', '+258879128683'),
('school_address', 'Av. Mouzinho de Alburquerque, Bairro de Chaimite'),
('school_city', 'Maputo'),
('school_country', 'Moçambique'),
('school_nuit', ''),
('school_primary_color', '#2563eb'),
('school_secondary_color', '#f59e0b'),
('mask_lastnames', '0'),
('consent_text', 'Autorizo a divulgação do nome do educando no Quadro de Honra da escola.'),
('facebook_url', ''),
('instagram_url', ''),
('twitter_url', ''),
('youtube_url', ''),
('linkedin_url', ''),
('office_hours', 'Segunda a Sexta: 07h00 - 17h00');

-- ====================================
-- Tabela: users (Utilizadores)
-- ====================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('direcao','coordenacao','secretaria','docente','encarregado') NOT NULL DEFAULT 'docente',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `force_password_change` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_secret` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Utilizador admin padrão (senha: admin)
-- NOTA: O hash abaixo é apenas um exemplo e pode não funcionar em todas as instalações PHP.
-- Após importar o schema, execute o script fix_admin.php para gerar um hash válido:
-- php fix_admin.php
-- Hash gerado com password_hash('admin', PASSWORD_ARGON2ID)
INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `force_password_change`) VALUES
('Administrador', 'admin@epbonssonhos.co.mz', '$argon2id$v=19$m=65536,t=4,p=1$TGVJYmFuZ21uSTRPQUJQRA$H9F5VBqn3F0LZVcMxKLPcBvJL3F0o8cKdRc2V3F0o8c', 'direcao', 1);

-- ====================================
-- Tabela: notices (Avisos/Circulares/Eventos da Vitrine)
-- ====================================
DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `summary` text,
  `body` longtext,
  `type` enum('aviso','circular','evento') NOT NULL DEFAULT 'aviso',
  `level` varchar(50) DEFAULT NULL COMMENT 'Pre|EP1|EP2|ESG1|ESG2|all',
  `class` varchar(50) DEFAULT NULL COMMENT '1ª|2ª|3ª...|all',
  `group_code` varchar(50) DEFAULT NULL COMMENT 'Turma A|B|C...|all',
  `unit` varchar(100) DEFAULT NULL COMMENT 'Unidade/Campus',
  `expires_at` datetime DEFAULT NULL,
  `attachments_json` text COMMENT 'JSON array de anexos',
  `status` enum('draft','review','published') NOT NULL DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `status` (`status`),
  KEY `level` (`level`),
  KEY `expires_at` (`expires_at`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: events (Calendário Académico)
-- ====================================
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `all_day` tinyint(1) NOT NULL DEFAULT 0,
  `location` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL COMMENT 'academico|cultural|desportivo|institucional|feriado',
  `recurrence_json` text COMMENT 'JSON para eventos recorrentes',
  `tags_json` text COMMENT 'JSON array de tags',
  `attachments_json` text COMMENT 'JSON array de anexos',
  `subscribe_url` varchar(500) DEFAULT NULL COMMENT 'URL de subscrição iCal',
  `status` enum('draft','published') NOT NULL DEFAULT 'published',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `starts_at` (`starts_at`),
  KEY `ends_at` (`ends_at`),
  KEY `category` (`category`),
  KEY `status` (`status`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: honor_board (Quadro de Honra/Mural)
-- ====================================
DROP TABLE IF EXISTS `honor_board`;
CREATE TABLE `honor_board` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) NOT NULL,
  `mask_lastname` tinyint(1) NOT NULL DEFAULT 0,
  `level` varchar(50) NOT NULL COMMENT 'Pre|EP1|EP2|ESG1|ESG2',
  `class` varchar(50) NOT NULL COMMENT '1ª|2ª|3ª...',
  `group_code` varchar(50) DEFAULT NULL COMMENT 'Turma A|B|C...',
  `period` enum('1T','2T','3T','ANUAL') NOT NULL,
  `year` int(4) NOT NULL,
  `distinction` enum('academico','civico','desporto','artes') NOT NULL,
  `average` decimal(4,1) DEFAULT NULL COMMENT 'Média/classificação',
  `notes` text COMMENT 'Observações',
  `photo` varchar(255) DEFAULT NULL,
  `consent` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `level` (`level`),
  KEY `class` (`class`),
  KEY `period` (`period`),
  KEY `year` (`year`),
  KEY `distinction` (`distinction`),
  KEY `status` (`status`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: teachers (Diretório de Docentes)
-- ====================================
DROP TABLE IF EXISTS `teachers`;
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` enum('direcao','coordenacao','docente') NOT NULL DEFAULT 'docente',
  `subjects_json` text COMMENT 'JSON array de disciplinas',
  `degree` varchar(255) DEFAULT NULL COMMENT 'Titulação/Formação',
  `bio` text,
  `projects_json` text COMMENT 'JSON array de projetos/links',
  `office_hours` varchar(255) DEFAULT NULL COMMENT 'Horário de atendimento',
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `role` (`role`),
  KEY `status` (`status`),
  KEY `order_position` (`order_position`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: courses (Oferta Educativa por Nível)
-- ====================================
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `level` enum('Pre','EP1','EP2','ESG1','ESG2') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `core_subjects_json` text COMMENT 'JSON array de disciplinas nucleares',
  `skills_json` text COMMENT 'JSON array de competências desenvolvidas',
  `shifts_json` text COMMENT 'JSON array de turnos/horários',
  `docs_json` text COMMENT 'JSON array de documentos/planos',
  `image` varchar(255) DEFAULT NULL,
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `level` (`level`),
  KEY `status` (`status`),
  KEY `order_position` (`order_position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Oferta educativa padrão
INSERT INTO `courses` (`level`, `title`, `description`, `core_subjects_json`, `skills_json`, `order_position`, `status`) VALUES
('Pre', 'Pré-Escolar', 'Educação pré-escolar para crianças dos 3 aos 5 anos, com foco no desenvolvimento integral através de actividades lúdicas e pedagógicas.', 
'["Português","Matemática Inicial","Expressão Artística","Educação Física","Conhecimento do Mundo"]', 
'["Socialização","Coordenação motora","Linguagem oral","Expressão criativa","Autonomia"]', 1, 'active'),

('EP1', 'Ensino Primário 1º Grau', 'Ensino Primário do 1º Grau (1ª a 5ª classe), alinhado ao currículo moçambicano com metodologias activas e apoio pedagógico individualizado.', 
'["Português","Matemática","Ciências Naturais","Ciências Sociais","Educação Física","Educação Musical","Educação Visual","Inglês (4ª-5ª)"]', 
'["Literacia","Numeracia","Pensamento crítico","Trabalho em equipa","Cidadania"]', 2, 'active'),

('EP2', 'Ensino Primário 2º Grau', 'Ensino Primário do 2º Grau (6ª e 7ª classe), consolidando os saberes fundamentais e preparando para o ensino secundário.', 
'["Português","Matemática","Ciências Naturais","Ciências Sociais","Inglês","Educação Física","Educação Visual","Educação Musical","Habilidades para Vida"]', 
'["Literacia avançada","Raciocínio lógico","Pesquisa","Comunicação","Responsabilidade social"]', 3, 'active'),

('ESG1', 'Ensino Secundário Geral 1º Ciclo', 'Ensino Secundário Geral do 1º Ciclo (8ª a 10ª classe), com currículo diversificado e orientação vocacional.', 
'["Português","Matemática","Biologia","Física","Química","Geografia","História","Inglês","Francês","Educação Física","Educação Visual","Tecnologias de Informação"]', 
'["Pensamento científico","Análise crítica","Resolução de problemas","Literacia digital","Projecto de vida"]', 4, 'active'),

('ESG2', 'Ensino Secundário Geral 2º Ciclo', 'Ensino Secundário Geral do 2º Ciclo (11ª e 12ª classe), preparando para o ensino superior e mercado de trabalho.', 
'["Português","Matemática","Biologia","Física","Química","Geografia","História","Inglês","Francês","Filosofia","Educação Física","TIC"]', 
'["Autonomia","Gestão do tempo","Investigação","Empreendedorismo","Liderança"]', 5, 'active');

-- ====================================
-- Tabela: news (Notícias/Blog)
-- ====================================
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text,
  `body` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tags_json` text COMMENT 'JSON array de tags',
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `status` (`status`),
  KEY `category` (`category`),
  KEY `created_by` (`created_by`),
  KEY `published_at` (`published_at`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: faqs (Perguntas Frequentes)
-- ====================================
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL COMMENT 'admissoes|mensalidades|pedagogico|infraestrutura|outros',
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category` (`category`),
  KEY `status` (`status`),
  KEY `order_position` (`order_position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- FAQs padrão
INSERT INTO `faqs` (`question`, `answer`, `category`, `order_position`, `status`) VALUES
('Quais são os níveis de ensino oferecidos?', 'A Escola Privada Bons Sonhos oferece Pré-Escolar, Ensino Primário (EP1 e EP2) e Ensino Secundário Geral (ESG1 e ESG2), cobrindo toda a formação desde os 3 anos até à conclusão da 12ª classe.', 'admissoes', 1, 'active'),
('Como faço para inscrever o meu filho?', 'As inscrições podem ser feitas presencialmente na secretaria da escola ou através do formulário online disponível na secção Admissões. É necessário apresentar o Bilhete de Identidade do encarregado, certidão de nascimento do aluno e declaração da escola anterior.', 'admissoes', 2, 'active'),
('Qual é o horário de funcionamento?', 'A escola funciona de Segunda a Sexta-feira, das 07h00 às 17h00. Oferecemos turnos manhã e tarde, conforme o nível de ensino.', 'pedagogico', 3, 'active'),
('A escola oferece transporte escolar?', 'Sim, dispomos de serviço de transporte escolar com rotas que cobrem várias zonas de Maputo. Entre em contacto connosco para mais informações.', 'infraestrutura', 4, 'active'),
('Existem bolsas de estudo disponíveis?', 'Sim, a escola oferece um programa de bolsas parciais para famílias com comprovada necessidade económica e para alunos com excelente aproveitamento académico. Consulte os critérios na secção Admissões & Bolsas.', 'admissoes', 5, 'active');

-- ====================================
-- Tabela: admissions (Formulários de Admissão)
-- ====================================
DROP TABLE IF EXISTS `admissions`;
CREATE TABLE `admissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) NOT NULL,
  `student_birthdate` date NOT NULL,
  `student_gender` enum('M','F') DEFAULT NULL,
  `parent_name` varchar(255) NOT NULL,
  `parent_email` varchar(255) NOT NULL,
  `parent_phone` varchar(50) NOT NULL,
  `level_interested` varchar(50) NOT NULL COMMENT 'Pre|EP1|EP2|ESG1|ESG2',
  `class_interested` varchar(50) DEFAULT NULL,
  `message` text,
  `consent` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','contacted','enrolled','rejected') NOT NULL DEFAULT 'pending',
  `notes` text COMMENT 'Notas internas',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `level_interested` (`level_interested`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: audit_logs (Logs de Auditoria)
-- ====================================
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL COMMENT 'created|updated|deleted|published|login|logout',
  `table_name` varchar(100) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `action` (`action`),
  KEY `table_name` (`table_name`),
  KEY `created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- Tabela: galleries (Galerias de Infraestrutura)
-- ====================================
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE `galleries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `images_json` text NOT NULL COMMENT 'JSON array de imagens',
  `category` varchar(100) DEFAULT NULL COMMENT 'salas|laboratorios|biblioteca|desporto|eventos',
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category` (`category`),
  KEY `status` (`status`),
  KEY `order_position` (`order_position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET foreign_key_checks = 1;
