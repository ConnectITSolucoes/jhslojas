-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 31/07/2025 às 15:18
-- Versão do servidor: 10.6.22-MariaDB
-- Versão do PHP: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `jhslojas_01`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `admin`
--

CREATE TABLE `admin` (
  `usuario` varchar(20) NOT NULL DEFAULT '',
  `senha` varchar(50) NOT NULL,
  `nome` varchar(150) NOT NULL DEFAULT '',
  `cnpj` varchar(20) NOT NULL DEFAULT '',
  `endereco` varchar(60) NOT NULL DEFAULT '',
  `bairro` varchar(50) NOT NULL DEFAULT '',
  `cidade` varchar(50) NOT NULL DEFAULT '',
  `uf` char(2) NOT NULL DEFAULT '',
  `cep` varchar(10) NOT NULL DEFAULT '',
  `email` varchar(70) NOT NULL DEFAULT '',
  `fone` varchar(12) NOT NULL DEFAULT '',
  `fax` varchar(12) NOT NULL,
  `data_cadastro` date NOT NULL DEFAULT '0000-00-00'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `admin`
--

INSERT INTO `admin` (`usuario`, `senha`, `nome`, `cnpj`, `endereco`, `bairro`, `cidade`, `uf`, `cep`, `email`, `fone`, `fax`, `data_cadastro`) VALUES
('jhslojas', 'jhs123', 'JHS Lojas', '-', 'Rua Cel. Feddersen nº 1885', 'Centro', 'Taió', 'SC', '89190-000', 'atendimento@jhslojas.com.br', '47-3545-1727', '47', '2011-12-12');

-- --------------------------------------------------------

--
-- Estrutura para tabela `promocao`
--

CREATE TABLE `promocao` (
  `codigo` int(11) NOT NULL,
  `nome` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `promocao`
--

INSERT INTO `promocao` (`codigo`, `nome`) VALUES
(2, ''),
(1, '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `promocaofoto`
--

CREATE TABLE `promocaofoto` (
  `codigo` int(10) NOT NULL,
  `prom_codigo` int(10) NOT NULL,
  `arquivo` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `promocaofoto`
--

INSERT INTO `promocaofoto` (`codigo`, `prom_codigo`, `arquivo`) VALUES
(109, 2, '01_02_17_07_53_24_000000.jpg'),
(108, 1, '01_02_17_07_53_12_000000.jpg');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`usuario`);

--
-- Índices de tabela `promocao`
--
ALTER TABLE `promocao`
  ADD PRIMARY KEY (`codigo`);

--
-- Índices de tabela `promocaofoto`
--
ALTER TABLE `promocaofoto`
  ADD PRIMARY KEY (`codigo`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `promocao`
--
ALTER TABLE `promocao`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `promocaofoto`
--
ALTER TABLE `promocaofoto`
  MODIFY `codigo` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
