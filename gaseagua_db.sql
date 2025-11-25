CREATE database if not exists `gaseagua_db` default character set utf8mb4 collate utf8mb4_general_ci;
USE `gaseagua_db`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `itens_venda` (
  `id` int(11) NOT NULL,
  `venda_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `itens_venda` (`id`, `venda_id`, `produto_id`, `quantidade`, `preco_unitario`, `subtotal`) VALUES
(1, 1, 2, 3, 12.00, 36.00),
(2, 2, 1, 2, 110.00, 220.00),
(3, 3, 6, 10, 200.00, 2000.00),
(4, 4, 7, 3, 100.00, 300.00),
(5, 4, 6, 2, 200.00, 400.00);


CREATE TABLE `movimentacoes_estoque` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `tipo_movimentacao` enum('ENTRADA','SAIDA') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `data_movimentacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `movimentacoes_estoque` (`id`, `produto_id`, `tipo_movimentacao`, `quantidade`, `data_movimentacao`) VALUES
(1, 1, 'ENTRADA', 50, '2025-11-21 18:24:27'),
(2, 2, 'ENTRADA', 120, '2025-11-21 18:24:27'),
(3, 2, 'SAIDA', 20, '2025-11-21 18:27:01'),
(4, 6, 'ENTRADA', 20, '2025-11-21 18:44:58'),
(5, 2, 'SAIDA', 1, '2025-11-21 18:53:23'),
(6, 2, 'SAIDA', 3, '2025-11-21 19:00:29'),
(7, 1, 'SAIDA', 2, '2025-11-21 19:05:51'),
(8, 6, 'SAIDA', 10, '2025-11-21 19:06:41'),
(9, 7, 'ENTRADA', 60, '2025-11-21 19:09:46'),
(10, 7, 'SAIDA', 3, '2025-11-21 19:10:09'),
(11, 6, 'SAIDA', 2, '2025-11-21 19:10:09');


CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `unidade_medida` varchar(10) NOT NULL,
  `preco_venda` decimal(10,2) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `produtos` (`id`, `nome`, `unidade_medida`, `preco_venda`, `descricao`, `ativo`, `data_cadastro`) VALUES
(1, 'Gás GLP 13kg', 'KG', 110.00, NULL, 1, '2025-11-21 16:11:01'),
(2, 'Água Mineral 20L', 'Litros', 12.00, NULL, 1, '2025-11-21 16:11:01'),
(3, 'Gás GLP 15 litros', 'Litros', 125.00, NULL, 1, '2025-11-21 17:31:34'),
(4, 'Água Mineral 600ml', 'Litros', 3.00, NULL, 1, '2025-11-21 17:32:10'),
(5, 'Agua Mineral', 'Litros', 150.00, '', 1, '2025-11-21 18:32:17'),
(6, 'GÁS OXIGENIO', 'LITROS', 200.00, '', 1, '2025-11-21 18:44:22'),
(7, 'Gas de cozinha', 'kg', 100.00, '', 1, '2025-11-21 19:09:03');


CREATE TABLE `saldo_estoque_atual` (
`produto_id` int(11)
,`produto_nome` varchar(100)
,`saldo_atual` decimal(33,0)
);


CREATE TABLE `vendas` (
  `id` int(11) NOT NULL,
  `data_venda` timestamp NOT NULL DEFAULT current_timestamp(),
  `valor_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `vendas` (`id`, `data_venda`, `valor_total`) VALUES
(1, '2025-11-21 19:00:29', 36.00),
(2, '2025-11-21 19:05:51', 220.00),
(3, '2025-11-21 19:06:41', 2000.00),
(4, '2025-11-21 19:10:09', 700.00);


DROP TABLE IF EXISTS `saldo_estoque_atual`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `saldo_estoque_atual`  AS SELECT `p`.`id` AS `produto_id`, `p`.`nome` AS `produto_nome`, sum(case when `me`.`tipo_movimentacao` = 'ENTRADA' then `me`.`quantidade` else 0 end) - sum(case when `me`.`tipo_movimentacao` = 'SAIDA' then `me`.`quantidade` else 0 end) AS `saldo_atual` FROM (`produtos` `p` left join `movimentacoes_estoque` `me` on(`p`.`id` = `me`.`produto_id`)) GROUP BY `p`.`id`, `p`.`nome` ;


ALTER TABLE `itens_venda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venda_id` (`venda_id`),
  ADD KEY `produto_id` (`produto_id`);


ALTER TABLE `movimentacoes_estoque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);


ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);


ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `itens_venda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;


ALTER TABLE `movimentacoes_estoque`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `itens_venda`
  ADD CONSTRAINT `itens_venda_ibfk_1` FOREIGN KEY (`venda_id`) REFERENCES `vendas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itens_venda_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);


ALTER TABLE `movimentacoes_estoque`
  ADD CONSTRAINT `movimentacoes_estoque_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
