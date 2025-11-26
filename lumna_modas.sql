-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 25/11/2025 às 14:13
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `lumna_modas`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `descricao`, `ativo`) VALUES
(1, 'Vestidos', 'Vestidos modestos e elegantes', 1),
(2, 'Blusas', 'Blusas com estilo atemporal', 1),
(3, 'Saias', 'Saias confortáveis e estilosas', 1),
(4, 'Acessórios', 'Complementos para valorizar seu visual', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `enderecos`
--

CREATE TABLE `enderecos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `logradouro` varchar(255) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `principal` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens_contato`
--

CREATE TABLE `mensagens_contato` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `assunto` enum('duvida','sugestao','reclamacao','elogio','orcamento','outro') DEFAULT 'duvida',
  `mensagem` text NOT NULL,
  `status` enum('nova','lida','respondida','arquivada') DEFAULT 'nova',
  `usuario_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `data_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_resposta` timestamp NULL DEFAULT NULL,
  `resposta` text DEFAULT NULL,
  `respondido_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `mensagens_contato`
--

INSERT INTO `mensagens_contato` (`id`, `nome_completo`, `email`, `telefone`, `assunto`, `mensagem`, `status`, `usuario_id`, `ip_address`, `user_agent`, `data_envio`, `data_resposta`, `resposta`, `respondido_por`) VALUES
(1, 'david', 'david@teste.com', '(14) 99687-3781', 'duvida', 'rfgsdsffgdfsg sdfsdf s sdfsdf s sdfsdfsdfs', 'nova', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:10:19', NULL, NULL, NULL),
(2, 'daniel aguiar almeida', 'daniel.almeida@gmail.com', '(14) 99867-5423', 'duvida', 'ert e ert 3et 3t t534 t3t tgeft rjtji 6t i 5 5', 'nova', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', '2025-11-18 12:12:30', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `estoque` int(11) DEFAULT 0,
  `imagem_principal` varchar(500) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `tamanhos_disponiveis` varchar(100) DEFAULT 'P,M,G,GG',
  `detalhes` text DEFAULT NULL,
  `destaque` tinyint(1) DEFAULT 0,
  `peso_gramas` int(11) DEFAULT NULL,
  `dimensoes` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `cores_disponiveis` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `categoria_id`, `estoque`, `imagem_principal`, `ativo`, `data_criacao`, `tamanhos_disponiveis`, `detalhes`, `destaque`, `peso_gramas`, `dimensoes`, `material`, `cores_disponiveis`) VALUES
(1, 'Vestido Azul Midi', 'Vestido midi em tecido leve e fluido na cor azul. Apresenta estampa floral delicada, decote V e mangas 3/4.', 89.90, 1, 15, 'https://ph-cdn3.ecosweb.com.br/imagens01/foto/mkp76/moda-feminina/vestidos/vestido-miss-misses-midi-michele_2326614_600_1.jpg', 1, '2025-11-18 12:28:56', 'P,M,G,GG', 'Ideal para um look modesto e elegante. Composição: 100% Viscose. Lavagem suave.', 0, NULL, NULL, 'Viscose', 'Azul,Branco'),
(2, 'Vestido de Tule', 'Vestido de tule com forro, apresentando um caimento leve e sofisticado.', 59.90, 1, 8, 'https://cdn.awsli.com.br/2500x2500/1185/1185891/produto/255654510/foto-13-02-2024--18-40-30-omw33vsn3d.jpg', 1, '2025-11-18 12:28:56', 'P,M,G,GG', '', 0, NULL, NULL, 'Tule com forro', 'Preto,Branco,Rosa'),
(3, 'Saia Alfaiataria', 'Saia de alfaiataria em corte evasê na cor cinza. Peça versátil que combina com o ambiente de trabalho.', 79.90, 3, 12, 'https://shoulder.fbitsstatic.net/img/p/saia-alfaiataria-cinza-155175/349159-9.jpg?w=1200', 1, '2025-11-18 12:28:56', 'P,M,G,GG', 'O tecido de qualidade garante um caimento impecável. Fechamento com zíper invisível.', 0, NULL, NULL, 'Poliéster', 'Cinza,Preto,Bege'),
(7, 'Saia Jeans', 'Saia jeans tradicional com comprimento midi. Possui lavagem moderna e tecido de alta durabilidade. Uma peça essencial para um guarda-roupa modesto e estiloso. ', 119.90, 3, 14, 'https://cdn.simplo7.net/static/3148/sku/lancamentos-moda-evangelica-saia-evangelica-jeans-gode-stone-delicate-jeans-moda-evangelica-06038-p-1676551382152.jpg', 1, '2025-11-18 12:51:14', 'P,M,G,GG', '', 0, NULL, NULL, '100% Algodão.', NULL),
(8, 'T-shirt', 'T-shirt, super confortável e com alta respirabilidade. Cores disponíveis: branco, preto e off-white. Ideal para o dia a dia. Escolha seu tamanho e cor favorita', 39.90, 2, 18, 'https://cdn.awsli.com.br/2500x2500/1699/1699730/produto/358849055/jesuspaodemel-0o61at163f.jpg', 1, '2025-11-18 12:53:00', 'P,M,G,GG', '', 0, NULL, NULL, '100% algodão egípcio', NULL),
(9, 'Blazer Elegante', 'Blazer acinturado. Possui forro interno e detalhes de botão dourado. Perfeito para finalizar looks com elegância e sofisticação. Cores: Rosa e Verde Musgo.', 159.90, 2, 31, 'https://www.chicprincess.com.br/wp-content/uploads/2023/03/blazer-feminino-slim-fit-acinturado-colorido-1.jpg', 1, '2025-11-18 12:54:29', 'P,M,G,GG', '', 0, NULL, NULL, 'tecido de sarja leve', NULL),
(10, 'Saia Midi em Tule', 'Saia Midi de Tule que proporciona conforto e elegância. Modelagem ampla que valoriza a silhueta. Ideal para compor looks modernos e sofisticados', 129.90, 3, 12, 'https://www.lojavirtual44.com.br/wp-content/uploads/2024/07/saia-midi-em-tule-forrado-estilo-romantico-atacado-rua-44-goiania-loja-lola-modas-370x465.png', 1, '2025-11-18 12:56:37', 'P,M,G,GG', '', 0, NULL, NULL, 'Composição:15% Poliéster 20% Rayon 10% Viscose 55% Poliamida - Forro: 80% Seda 20% Poliéster .', NULL),
(11, 'Blusa Social Elegante', 'Blusa Social com mangas bufantes e forro interno. Detalhes românticos que complementam qualquer visual modesto. Perfeita para ocasiões especiais. Lavagem à mão recomendada.', 69.90, 2, 44, 'https://static.zattini.com.br/produtos/camisa-social-feminina-manga-bufante-bordado-moderna-teodoro/14/QEC-0768-014/QEC-0768-014_zoom2.jpg?ts=1762865472&ims=544x', 1, '2025-11-18 12:57:18', 'P,M,G,GG', '', 0, NULL, NULL, '100% Algodão.', NULL),
(12, 'Conjunto de Tricô', 'Conjunto composto por cardigan e top em tricô de alta qualidade. Textura sofisticada e caimento impecável. Ideal para dias mais frescos sem abrir mão do estilo. ', 149.90, 2, 10, 'https://cdn.dooca.store/150942/products/img-2529_1500x2000.jpeg?v=1720473790&webp=0', 1, '2025-11-18 12:58:08', 'P,M,G,GG', '', 0, NULL, NULL, '100% Lã Merino.', NULL),
(13, 'Vestido Longo Floral', 'Vestido longo com estampa floral delicada e mangas largas. Modelagem fluida que proporciona movimento e elegância. Perfeito para eventos formais e casamentos. ', 139.90, 1, 7, 'http://localhost/TCC-LunnaModas/WhatsApp-Image-2021-06-17-at-16.07.30.jpeg', 1, '2025-11-18 12:58:57', 'P,M,G,GG', '', 0, NULL, NULL, ' 100% Chiffon.', NULL),
(14, 'Macacão Elegante', 'Macacão em tecido crepe com cintura marcada e pernas largas. Peça versátil que pode ser usada do dia à noite. Fechamento frontal com botões decorativos.', 169.90, 1, 0, 'https://a-static.mlcdn.com.br/450x450/macacao-feminino-longo-pantalona-moda-social-macaquinho-via-mr/viamr/mr00230-20/cc282aa6b541ca619114abf27fcf8bdb.jpeg', 1, '2025-11-18 12:59:40', 'P,M,G,GG', '', 0, NULL, NULL, '100% Viscose.', NULL),
(15, 'Casaco de Linho', 'Casaco oversized em linho puro, perfeito para layering. Corte reto e comprimento midi que complementa qualquer look. Ideal para transição de estações', 189.90, 2, 12, 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 1, '2025-11-18 13:00:29', 'P,M,G,GG', '', 0, NULL, NULL, '100% Linho.', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aceita_marketing` tinyint(1) DEFAULT 1,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome_completo`, `email`, `telefone`, `senha`, `data_cadastro`, `data_atualizacao`, `aceita_marketing`, `ativo`) VALUES
(1, 'David', 'david@teste.com', '14996873781', '$2y$10$jD6I9rOTYvTPFVhtlYEwuuPIgwHxp16k7atO9zp26WfpiMYlrKSG6', '2025-10-28 12:27:36', '2025-10-28 12:27:36', 1, 1),
(4, 'daniel aguiar almeida', 'daniel.almeida@gmail.com', '(14) 99867-5423', '$2y$10$xrfbPfALzJv68yb2Ev9.4OnKU2DZ9ZpzpiXEtGQjKMEFWxLItYukm', '2025-11-18 12:21:50', '2025-11-18 12:21:50', 1, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `enderecos`
--
ALTER TABLE `enderecos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `respondido_por` (`respondido_por`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_assunto` (`assunto`),
  ADD KEY `idx_data_envio` (`data_envio`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `enderecos`
--
ALTER TABLE `enderecos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `enderecos`
--
ALTER TABLE `enderecos`
  ADD CONSTRAINT `enderecos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  ADD CONSTRAINT `mensagens_contato_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `mensagens_contato_ibfk_2` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
