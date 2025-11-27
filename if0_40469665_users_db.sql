-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql111.infinityfree.com
-- Tempo de geração: 27/11/2025 às 16:26
-- Versão do servidor: 11.4.7-MariaDB
-- Versão do PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `if0_40469665_users_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `local` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `eventos`
--

INSERT INTO `eventos` (`id`, `titulo`, `descricao`, `local`) VALUES
(1, 'Palestra: Inteligência Artificial', 'Explorando os avanços da IA e suas aplicações no mundo moderno.', 'Auditório Principal'),
(2, 'Workshop: Robótica Educacional', 'Aprenda os fundamentos da robótica e construa seu primeiro robô.', 'Sala 204'),
(3, 'Competição: Hackathon', 'Desafie suas habilidades de programação em uma maratona de 24h.', 'Laboratório de Informática'),
(4, 'Exposição: Projetos de Pesquisa', 'Conheça os projetos inovadores desenvolvidos por nossos alunos.', 'Hall de Entrada'),
(5, 'Minicurso: IoT', 'Introdução à Internet das Coisas e desenvolvimento de projetos.', 'Sala Maker'),
(6, 'Mesa Redonda: Futuro da Tecnologia', 'Debate sobre as tendências tecnológicas para os próximos anos.', 'Auditório B');

-- --------------------------------------------------------

--
-- Estrutura para tabela `inscricoes`
--

CREATE TABLE `inscricoes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `projetos`
--

CREATE TABLE `projetos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `projetos`
--

INSERT INTO `projetos` (`id`, `user_id`, `titulo`, `descricao`, `categoria`, `criado_em`) VALUES
(7, 2, 'Apresentacao do Meu Fiel Seguidor', 'Apresento a voces Lucas Viscovini dos Santos', 'Stand Up', '2025-11-24 02:12:45'),
(8, 3, 'ApresentaÃ§Ã£o de listas encadeadas', 'IniciaÃ§Ã£o a listas encadeadas!!!!!', 'ComputaÃ§Ã£o', '2025-11-24 18:45:17'),
(9, 4, 'Arco e Flecha', 'Arcotangente, Arcoseno e Arcocoseno', 'Viniboy', '2025-11-24 19:10:33');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Teste', 'teste@silva.com', '$2y$10$CzwE4oKrpwUZxKTEj6TkgeY8UZ6lSi1mCYQkqYpY8SV0LbipJylBu'),
(2, 'Barney o Dinossauro', 'barney@email.com', '$2y$10$wE5qYq95xxgDlcZ7YoywmuXaQXQ6yqUzICzlryHX3UQWvU8M/fWhK'),
(3, 'Ligeirinho', 'ligeirinho@tesudo.com', '$2y$10$sGnxLcIBHBYjmCvFilH8k.11qpwFN6bq2UGjzyhHicffyVGW9dRiG'),
(4, 'PajÃ©', 'paje@indio.com', '$2y$10$kIJmMXToECvO4qVPxyE6i.4wRIeyyIIxWVAL2ZqrVTMcybtcHRdse');

--
-- Índices de tabelas apagadas
--

--
-- Índices de tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `inscricoes`
--
ALTER TABLE `inscricoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `evento_id` (`evento_id`);

--
-- Índices de tabela `projetos`
--
ALTER TABLE `projetos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- AUTO_INCREMENT de tabelas apagadas
--

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `inscricoes`
--
ALTER TABLE `inscricoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `projetos`
--
ALTER TABLE `projetos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para dumps de tabelas
--

--
-- Restrições para tabelas `inscricoes`
--
ALTER TABLE `inscricoes`
  ADD CONSTRAINT `inscricoes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscricoes_ibfk_2` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
