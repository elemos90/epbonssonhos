-- ====================================
-- Tabela: hero_slides (Slider da Homepage)
-- ====================================
DROP TABLE IF EXISTS `hero_slides`;
CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL COMMENT 'Título principal',
  `title_highlight_1` varchar(100) DEFAULT NULL COMMENT 'Primeira palavra destacada',
  `title_highlight_2` varchar(100) DEFAULT NULL COMMENT 'Segunda palavra destacada',
  `subtitle` text COMMENT 'Subtítulo/Descrição',
  `background_image` varchar(255) NOT NULL COMMENT 'Imagem de fundo do slide',
  `side_image` varchar(255) DEFAULT NULL COMMENT 'Imagem lateral (estudante)',
  `button_1_text` varchar(100) DEFAULT NULL,
  `button_1_url` varchar(255) DEFAULT NULL,
  `button_1_style` enum('primary','secondary','outline') DEFAULT 'primary',
  `button_2_text` varchar(100) DEFAULT NULL,
  `button_2_url` varchar(255) DEFAULT NULL,
  `button_2_style` enum('primary','secondary','outline') DEFAULT 'outline',
  `order_position` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `order_position` (`order_position`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir slide padrão
INSERT INTO `hero_slides` (`title`, `title_highlight_1`, `title_highlight_2`, `subtitle`, `background_image`, `side_image`, `button_1_text`, `button_1_url`, `button_1_style`, `button_2_text`, `button_2_url`, `button_2_style`, `order_position`, `status`) VALUES
('Melhor Futuro Para Os Seus Filhos', 'Melhor', 'Os Seus Filhos', 'Educação de qualidade alinhada ao programa curricular moçambicano, do Pré-Escolar ao Ensino Secundário.', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1920&h=1080&fit=crop', 'hero-student.png', 'Ver Programas', '/cursos', 'primary', 'Inscrever-se', '/admissoes', 'outline', 1, 'active'),
('Prepare-se Para o Futuro', 'Prepare-se', 'Futuro', 'Metodologias inovadoras e corpo docente qualificado para formar os líderes de amanhã.', 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1920&h=1080&fit=crop', NULL, 'Conhecer a Escola', '/sobre', 'primary', 'Falar Connosco', '/contactos', 'outline', 2, 'active'),
('Educação de Excelência', 'Educação', 'Excelência', 'Infraestrutura moderna e ambiente acolhedor para o desenvolvimento integral dos nossos alunos.', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1920&h=1080&fit=crop', NULL, 'Ver Instalações', '/sobre', 'primary', 'Agendar Visita', '/admissoes', 'outline', 3, 'active');
