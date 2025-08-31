-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 22/08/2025 às 01:05
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bdbiblioteca`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `leitor`
--

CREATE TABLE `leitor` (
  `id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `nascimento` date NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `sexo` varchar(30) NOT NULL,
  `logradouro` varchar(160) NOT NULL,
  `cidade` varchar(120) NOT NULL,
  `uf` varchar(2) NOT NULL,
  `cep` varchar(9) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(160) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `bairro` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `leitor`
--

INSERT INTO `leitor` (`id`, `nome`, `nascimento`, `cpf`, `sexo`, `logradouro`, `cidade`, `uf`, `cep`, `telefone`, `email`, `numero`, `bairro`) VALUES
(1, 'Jose Pereira da Silva', '4444-04-04', '11111111111', 'Masculino', 'Avenida Jaime Canet ', 'Xambrê', 'PR', '15255555', '2222222222', 'loui25@gmail.com', '283', 'cemtro'),
(2, 'joão gomesss', '0555-05-05', '55555555555', 'Masculino', 'av joão gomes', 'cwsacs', 'PB', '99999999', '9999999999', 'dhsvsfj@gmail.com', '56', 'cemtro'),
(4, 'Maria Buchweitz ', '0002-02-22', '99999999999', 'Feminino', 'av joão gomes', 'xique xique', 'BA', '55555555', '66666666666', 'aaaaaa@gmail.com', '999', 'barra seca'),
(5, 'kaue lopes cardoso', '0088-08-08', '62589999999', 'Prefiro não informar', 'av joão gomes', 'cwsacs', 'MG', '88888888', '9999999999', 'kaue@gmail.com', '56', 'barra seca'),
(6, 'karina ', '0004-04-04', '55555555555', 'Feminino', 'gggggg', 'jacarezinho', 'SP', '99999999', '33333333333', 'kkkkkk@gmail.com', '658', 'barra seca');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `leitor`
--
ALTER TABLE `leitor`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `leitor`
--
ALTER TABLE `leitor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
