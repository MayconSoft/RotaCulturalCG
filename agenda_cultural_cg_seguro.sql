-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/11/2026 às 18:29
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `agenda_cultural_cg`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `descricao`) VALUES
(1, 'Música', 'Shows e apresentações musicais'),
(2, 'Teatro', 'Peças e apresentações teatrais'),
(3, 'Dança', 'Apresentações de dança'),
(4, 'Cinema', 'Exibições de filmes'),
(5, 'Cultura', 'Eventos culturais em geral'),
(6, 'Gastronomia', 'Eventos de comida e gastronomia'),
(7, 'show', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text NOT NULL,
  `data_evento` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fim` time NOT NULL,
  `local_nome` varchar(150) NOT NULL,
  `endereco` varchar(255) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `tipo_ingresso` enum('gratuito','pago') NOT NULL,
  `valor` decimal(10,2) DEFAULT 0.00,
  `status` enum('pendente','aprovado','reprovado') DEFAULT 'pendente',
  `motivo_reprovacao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `eventos`
--

INSERT INTO `eventos` (`id`, `usuario_id`, `categoria_id`, `nome`, `descricao`, `data_evento`, `hora_inicio`, `hora_fim`, `local_nome`, `endereco`, `imagem`, `tipo_ingresso`, `valor`, `status`, `motivo_reprovacao`) VALUES
(1, 1, 1, 'Festival Cultural de Campo Grande', 'Evento cultural com música e apresentações artísticas', '2026-12-01', '17:00:00', '20:30:00', '	Parque das Nações Indígenas', '	Avenida Afonso Pena, Campo Grande - MS', 'https://www.areasverdesdascidades.com.br/2021/12/parque-das-nacoes-indigenas-em-campo.html', 'gratuito', 0.00, 'aprovado', NULL),
(2, 1, 1, 'Festival de Música de Campo Grande', 'Evento cultural com apresentações musicais de artistas locais, valorizando a cultura de Campo Grande.', '2026-12-01', '20:00:00', '23:00:00', '	Parque das Nações Indígenas', '	Avenida Afonso Pena, Campo Grande - MS', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT1N-8I1DA7MK7A5zGXgzvcg2h1pQJaCAMWvYZHjayBkj8wSj2v82vk0b-m&s=10', 'gratuito', 0.00, 'aprovado', NULL),
(3, 3, 5, 'Batalha de rap', 'batalha de rap ', '2026-12-05', '18:00:00', '22:00:00', 'orla ', '	Avenida Afonso Pena, Campo Grande - MS', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/29/43/39/23/caption.jpg?w=1200&h=1200&s=1', 'gratuito', 0.00, 'aprovado', NULL),
(4, 3, 7, 'Show de teste', 'Evento criado para testar a rejeição.', '2026-12-25', '22:00:00', '06:00:00', 'orla', 'Avenida Afonso Pena, Campo Grande - MS', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShulzoedEaeJPfPbGfoiOj7ixTtOTAhVh64JT1OJL7iGyuzLY5m-xDkpk4&s=10', 'gratuito', 0.00, 'aprovado', NULL),
(5, 3, 1, 'Festival de Música de Campo Grande', 'Evento cultural com apresentações musicais de artistas locais, valorizando a cultura de Campo Grande.', '2026-12-20', '17:00:00', '22:00:00', '	Parque das Nações Indígenas', '	Avenida Afonso Pena, Campo Grande - MS', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/29/43/39/23/caption.jpg?w=1200&h=1200&s=1', 'gratuito', 0.00, 'aprovado', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('visitante','organizador','curador','administrador') NOT NULL DEFAULT 'visitante',
  `data_cadastro` timestamp NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

-- Contas fictícias para demonstração. A senha foi invalidada de propósito.
-- Após importar, crie/ajuste as contas de acesso no ambiente local.
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `data_cadastro`, `ativo`) VALUES
(1, 'Administrador de demonstração', 'admin@example.invalid', '!', 'administrador', '2026-11-30 01:02:17', 1),
(2, 'Curador de demonstração', 'curador@example.invalid', '!', 'curador', '2026-11-30 02:24:57', 1),
(3, 'Organizador de demonstração', 'organizador@example.invalid', '!', 'organizador', '2026-11-30 13:34:54', 1),
(4, 'Curador teste', 'curador.teste@example.invalid', '!', 'curador', '2026-11-30 13:58:51', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `eventos`
--
ALTER TABLE `eventos`
  ADD CONSTRAINT `eventos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `eventos_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
