<?php
// produtos.php - Página que busca produtos do banco de dados

// Configurações do banco de dados
$host = '127.0.0.1';
$dbname = 'lumna_modas';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buscar produtos ativos
    $stmt = $pdo->query("
        SELECT p.*, c.nome as categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        WHERE p.ativo = 1 
        ORDER BY p.data_criacao DESC
    ");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $produtos = [];
    error_log("Erro ao buscar produtos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lunna Modas Modesta - Produtos</title>
    <style>
        :root {
            --primary-color: #eebbbb;
            --secondary-color: #fbd5e5;
            --light-color: #ffffff;
            --dark-color: #333;
            --white: #fff;
            --gray: #f5f5f5;
            --shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
        }
        
        .nav-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.9);
            color: #000;
            text-decoration: none;
            font-weight: 600;
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
            transition: var(--transition);
            border: 2px solid transparent;
            box-shadow: var(--shadow);
            position: relative;
        }
        
        .nav-btn:hover {
            background-color: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .nav-btn:active {
            transform: translateY(0);
        }
        
        .cart-count {
            background-color: #ffa2b6;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
            position: absolute;
            top: -8px;
            right: -8px;
        }
        
        /* Botão de Acessibilidade Fixo */
        .accessibility-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .accessibility-toggle:hover {
            background: var(--secondary-color);
            transform: scale(1.1);
        }

        /* Controles de Acessibilidade - MODIFICADO */
        .accessibility-controls {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            border: 2px solid var(--primary-color);
            display: none; /* Inicialmente oculto */
            flex-direction: column;
            width: 300px;
        }

        .accessibility-controls.show {
            display: flex; /* Exibe quando a classe 'show' é adicionada */
        }

        .accessibility-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            border-bottom: 1px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .close-accessibility {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--dark-color);
        }

        .accessibility-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px 0;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .accessibility-btn:hover {
            background: var(--secondary-color);
            transform: scale(1.05);
        }

        .audio-status {
            font-size: 0.8rem;
            color: var(--dark-color);
            margin-top: 10px;
            text-align: center;
        }
        
        /* Banner Principal */
        .banner-principal {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .banner-principal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .banner-caption {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(238, 187, 187, 0.3), rgba(251, 213, 229, 0.3));
            display: flex;
            flex-direction: column;
            justify-content: center;
                    align-items: center;
            text-align: center;
            color: white;
            padding: 2rem;
        }
        
        .banner-caption h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .banner-caption p {
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        
        .banner-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .banner-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }
        
        h2 {
            text-align: center;
            margin: 2rem 0;
            font-size: 2rem;
            color: var(--dark-color);
        }
        
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .product-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer; /* Adicionado para indicar que é clicável */
        }
        
        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-info h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }
        
        .product-info p {
            font-size: 1.1rem;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .button {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
        }
        
        .button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .back-button {
            background: #eebbbf;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            display: block;
            margin: 2rem auto;
            max-width: 250px;
            text-align: center;
            text-decoration: none;
        }
        
        .back-button:hover {
            background: #e7aeae;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .cart-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 1rem;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            display: none;
            z-index: 1000;
        }
        
        /* Estilos da Página de Detalhes do Produto (Novo) */
        .product-detail-container {
            display: none; /* Inicia escondido */
            padding: 2rem 0;
        }

        .product-detail-content {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 2rem;
        }

        .detail-grid {
            display: flex;
            gap: 3rem;
            margin-top: 1rem;
            align-items: flex-start;
        }

        .detail-image {
            width: 45%;
            max-width: 500px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .detail-info {
            width: 55%;
        }

        .detail-info h2 {
            text-align: left;
            margin: 0 0 1rem 0;
            font-size: 2.5rem;
            color: var(--dark-color);
        }

        .detail-price {
            font-size: 1.8rem !important;
            color: var(--primary-color) !important;
            font-weight: 700 !important;
            margin-bottom: 1.5rem !important;
        }

        .detail-description {
            margin-bottom: 2rem;
        }

        .detail-description h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }

        .detail-options {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 2rem;
        }

        .detail-options label {
            font-weight: 600;
        }

        .detail-options select, .detail-options input[type="number"] {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
        }

        .detail-options input[type="number"] {
            width: 60px;
            text-align: center;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .detail-grid {
                flex-direction: column;
                gap: 1.5rem;
            }

            .detail-image, .detail-info {
                width: 100%;
                max-width: none;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .nav-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .banner-principal {
                height: 400px;
            }
            
            .banner-caption h1 {
                font-size: 2.2rem;
            }
            
            .product-list {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .detail-options {
                flex-wrap: wrap;
                gap: 10px;
            }
            .detail-options label {
                width: 100%;
                margin-top: 5px;
            }
            .detail-options select, .detail-options input[type="number"] {
                flex-grow: 1;
            }
            
            .accessibility-controls {
                top: 10px;
                left: 10px;
                padding: 10px;
                width: calc(100% - 20px);
            }

            .accessibility-btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }

            .accessibility-toggle {
                width: 50px;
                height: 50px;
                bottom: 10px;
                right: 10px;
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .nav-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .nav-btn {
                width: 100%;
                justify-content: center;
            }
            
            .banner-principal {
                height: 300px;
            }
            
            .banner-caption h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Botão de Acessibilidade Fixo -->
    <button class="accessibility-toggle" id="accessibilityToggle" aria-label="Abrir menu de acessibilidade">
        ♿
    </button>

    <!-- Controles de Acessibilidade -->
    <div class="accessibility-controls" id="accessibilityControls">
        <div class="accessibility-header">
            <h3 style="font-size: 1rem; color: var(--dark-color);">Acessibilidade</h3>
            <button class="close-accessibility" id="closeAccessibility" aria-label="Fechar menu de acessibilidade">
                ✕
            </button>
        </div>
        <button class="accessibility-btn" onclick="toggleAudioDescription()" id="audioToggle">
            🔊 Descrição por Áudio
        </button>
        <button class="accessibility-btn" onclick="readPageContent()">
            📖 Ler Conteúdo
        </button>
        <button class="accessibility-btn" onclick="increaseFontSize()">
            A+ Aumentar Fonte
        </button>
        <button class="accessibility-btn" onclick="decreaseFontSize()">
            A- Diminuir Fonte
        </button>
        <button class="accessibility-btn" onclick="toggleHighContrast()">
            🎨 Alto Contraste
        </button>
        <div class="audio-status" id="audioStatus">Áudio: Desativado</div>
    </div>

    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">𝐋𝐮𝐧𝐧𝐚 𝐌𝐨𝐝𝐚𝐬 𝐌𝐨𝐝𝐞𝐬𝐭𝐚</div>
            </div>
        </div>
    </header>
    
    <main>
        <div id="main-banner" class="banner-principal">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1350&q=80" alt="Moda Feminina Elegante">
            <div class="banner-caption">
                <h1>Moda que Expressa sua Essência</h1>
                <p>Descubra peças exclusivas que combinam elegância, conforto e personalidade</p>
                <button class="banner-btn" onclick="document.getElementById('loja').scrollIntoView({behavior: 'smooth'})">
                    Explorar Coleção
                </button>
            </div>
        </div>
        
        <section id="produtos">
            <section id="loja">
                <div class="container">
                    <h2>Nossos Produtos</h2>
                    
                    <div class="product-list">
                        <?php if (!empty($produtos)): ?>
                            <?php foreach ($produtos as $produto): ?>
                                <div class="product-item" onclick="mostrarDetalheProduto(<?= htmlspecialchars(json_encode($produto), ENT_QUOTES, 'UTF-8') ?>)">
                                    <img src="<?= htmlspecialchars($produto['imagem_principal']) ?>" 
                                         alt="<?= htmlspecialchars($produto['nome']) ?>" 
                                         class="product-image"
                                         onerror="this.src='https://via.placeholder.com/300x300?text=Imagem+Não+Encontrada'">
                                    <div class="product-info">
                                        <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                                        <p>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                                        <p style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem;">
                                            <?= htmlspecialchars($produto['categoria_nome']) ?>
                                        </p>
                                        <button class="button" onclick="event.stopPropagation(); adicionarProduto('<?= htmlspecialchars($produto['nome']) ?>', <?= $produto['preco'] ?>, 1, 'M')">
                                            Adicionar ao Carrinho
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                                <p>Nenhum produto encontrado.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </section>
        
        <div id="product-detail-container" class="product-detail-container">
            <div class="container">
                <div class="product-detail-content">
                    <a href="#" class="back-button" onclick="mostrarProdutos(); return false;">
                        ← Voltar para a Loja
                    </a>
                    
                    <div class="detail-grid">
                        <img id="detail-image" src="" alt="Imagem do Produto" class="detail-image">
                        
                        <div class="detail-info">
                            <h2 id="detail-name">Nome do Produto</h2>
                            <p id="detail-price" class="detail-price">R$ 0,00</p>
                            <p id="detail-category" style="color: #666; margin-bottom: 1rem;"></p>
                            
                            <div class="detail-description">
                                <h3>Detalhes:</h3>
                                <p id="detail-description-text">
                                    Descrição detalhada do produto.
                                </p>
                            </div>

                            <div class="detail-description" id="detail-materials" style="display: none;">
                                <h3>Material:</h3>
                                <p id="detail-materials-text"></p>
                            </div>
                            
                            <div class="detail-options">
                                <label for="detail-size">Tamanho:</label>
                                <select id="detail-size">
                                    <option value="P">P</option>
                                    <option value="M">M</option>
                                    <option value="G">G</option>
                                    <option value="GG">GG</option>
                                </select>
                                
                                <label for="detail-qty">Quantidade:</label>
                                <input type="number" id="detail-qty" value="1" min="1" max="50">
                            </div>
                            
                            <button class="button" id="detail-add-to-cart">Adicionar ao Carrinho</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <div class="cart-notification" id="notification">
        Produto adicionado ao carrinho!
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2025 Lunna Modas Modesta. Todos os direitos reservados.</p>
        </div>
    </footer>
    
    <script>
        // Variáveis para controle de acessibilidade
        let audioEnabled = false;
        let speechSynthesis = window.speechSynthesis;
        let currentUtterance = null;
        let highContrastEnabled = false;

        // Funções de acessibilidade (mantenha as mesmas do seu código anterior)
        document.addEventListener('DOMContentLoaded', function() {
            const accessibilityToggle = document.getElementById('accessibilityToggle');
            const accessibilityControls = document.getElementById('accessibilityControls');
            const closeAccessibility = document.getElementById('closeAccessibility');
            
            accessibilityToggle.addEventListener('click', function() {
                accessibilityControls.classList.toggle('show');
                if (audioEnabled) {
                    speakText('Menu de acessibilidade aberto');
                }
            });
            
            closeAccessibility.addEventListener('click', function() {
                accessibilityControls.classList.remove('show');
                if (audioEnabled) {
                    speakText('Menu de acessibilidade fechado');
                }
            });
            
            document.addEventListener('click', function(event) {
                if (!accessibilityControls.contains(event.target) && 
                    !accessibilityToggle.contains(event.target) && 
                    accessibilityControls.classList.contains('show')) {
                    accessibilityControls.classList.remove('show');
                }
            });
        });

        function toggleAudioDescription() {
            audioEnabled = !audioEnabled;
            const audioToggle = document.getElementById('audioToggle');
            const audioStatus = document.getElementById('audioStatus');
            
            if (audioEnabled) {
                audioToggle.textContent = '🔊 Descrição Ativa';
                audioStatus.textContent = 'Áudio: Ativado';
                audioStatus.style.color = 'green';
                speakText('Acessibilidade por áudio ativada. Passe o mouse sobre os elementos para ouvir descrições.');
            } else {
                audioToggle.textContent = '🔊 Descrição por Áudio';
                audioStatus.textContent = 'Áudio: Desativado';
                audioStatus.style.color = 'red';
                if (currentUtterance) {
                    speechSynthesis.cancel();
                }
            }
        }

        function speakText(text) {
            if (audioEnabled && speechSynthesis) {
                if (currentUtterance) {
                    speechSynthesis.cancel();
                }
                
                currentUtterance = new SpeechSynthesisUtterance(text);
                currentUtterance.lang = 'pt-BR';
                currentUtterance.rate = 0.9;
                currentUtterance.pitch = 1;
                currentUtterance.volume = 1;
                
                speechSynthesis.speak(currentUtterance);
            }
        }

        function readPageContent() {
            const mainContent = `Bem-vindo à Lunna Modas Modesta. Moda que Expressa sua Essência. Descubra peças exclusivas que combinam elegância, conforto e personalidade.`;
            speakText(mainContent);
        }

        function increaseFontSize() {
            document.body.style.fontSize = 'larger';
            speakText('Tamanho da fonte aumentado');
        }

        function decreaseFontSize() {
            document.body.style.fontSize = 'smaller';
            speakText('Tamanho da fonte diminuído');
        }

        function toggleHighContrast() {
            highContrastEnabled = !highContrastEnabled;
            
            if (highContrastEnabled) {
                document.body.style.filter = 'contrast(150%)';
                document.body.style.backgroundColor = '#000';
                document.body.style.color = '#fff';
                speakText('Modo de alto contraste ativado');
            } else {
                document.body.style.filter = 'none';
                document.body.style.backgroundColor = '';
                document.body.style.color = '';
                speakText('Modo de alto contraste desativado');
            }
        }

        // Event listeners para descrição de elementos
        document.addEventListener('DOMContentLoaded', function() {
            const productItems = document.querySelectorAll('.product-item');
            productItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    const productName = this.querySelector('h3')?.textContent || 'Produto';
                    const productPrice = this.querySelector('.product-info p')?.textContent || '';
                    if (audioEnabled) {
                        speakText(`${productName}. ${productPrice}`);
                    }
                });
            });

            const buttons = document.querySelectorAll('.button, .nav-btn, .banner-btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    if (audioEnabled) {
                        const text = this.textContent.trim();
                        speakText(text);
                    }
                });
            });
        });

        let carrinho = [];

        // Função para mostrar produtos
        function mostrarProdutos() {
            document.getElementById('main-banner').style.display = 'block';
            document.getElementById('produtos').style.display = 'block';
            document.getElementById('product-detail-container').style.display = 'none';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Função para mostrar os Detalhes do Produto
        function mostrarDetalheProduto(produto) {
            document.getElementById('detail-name').textContent = produto.nome;
            document.getElementById('detail-price').textContent = `R$ ${parseFloat(produto.preco).toFixed(2)}`;
            document.getElementById('detail-image').src = produto.imagem_principal;
            document.getElementById('detail-image').alt = produto.nome;
            document.getElementById('detail-description-text').textContent = produto.descricao;
            document.getElementById('detail-category').textContent = produto.categoria_nome || 'Sem categoria';
            document.getElementById('detail-qty').value = 1;

            // Mostrar materiais se existirem
            const materialsSection = document.getElementById('detail-materials');
            const materialsText = document.getElementById('detail-materials-text');
            if (produto.material) {
                materialsText.textContent = produto.material;
                materialsSection.style.display = 'block';
            } else {
                materialsSection.style.display = 'none';
            }

            // Atualiza o evento de "Adicionar ao Carrinho"
            const btnAddToCart = document.getElementById('detail-add-to-cart');
            btnAddToCart.onclick = () => {
                const tamanho = document.getElementById('detail-size').value;
                const quantidade = parseInt(document.getElementById('detail-qty').value);
                
                if (quantidade < 1) {
                    alert('A quantidade deve ser pelo menos 1.');
                    return;
                }
                adicionarProduto(produto.nome, produto.preco, quantidade, tamanho);
            };

            // Mostra a seção de Detalhes
            document.getElementById('main-banner').style.display = 'none';
            document.getElementById('produtos').style.display = 'none';
            document.getElementById('product-detail-container').style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Descrição por áudio do produto
            if (audioEnabled) {
                speakText(`${produto.nome}. Preço: ${parseFloat(produto.preco).toFixed(2)} reais. ${produto.descricao}`);
            }
        }

        // Carrinho de compras
        function adicionarProduto(nome, preco, quantidade = 1, tamanho = 'M') {
            const itemDetalhe = `${nome} (${tamanho})`;
            
            const produtoExistente = carrinho.find(item => item.nomeDetalhe === itemDetalhe);
            
            if (produtoExistente) {
                produtoExistente.quantidade += quantidade;
            } else {
                carrinho.push({
                    nome: nome,
                    nomeDetalhe: itemDetalhe,
                    preco: parseFloat(preco),
                    quantidade: quantidade,
                    tamanho: tamanho
                });
            }
            
            // Exibir notificação
            const notification = document.getElementById('notification');
            notification.textContent = `${nome} (${tamanho}) adicionado ao carrinho!`;
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
            
            atualizarCarrinho();
            salvarCarrinho();
            
            // Feedback de áudio
            if (audioEnabled) {
                speakText(`${nome} adicionado ao carrinho com sucesso`);
            }
        }

        function atualizarCarrinho() {
            const cartCount = document.getElementById('cart-count');
            const totalItens = carrinho.reduce((total, item) => total + item.quantidade, 0);
            cartCount.textContent = totalItens;
        }

        function salvarCarrinho() {
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
        }

        function carregarCarrinho() {
            const carrinhoSalvo = localStorage.getItem('carrinho');
            if (carrinhoSalvo) {
                carrinho = JSON.parse(carrinhoSalvo);
                atualizarCarrinho();
            } else {
                atualizarCarrinho();
            }
        }

        // Inicializar
        window.addEventListener("DOMContentLoaded", () => {
            carregarCarrinho();
            mostrarProdutos();
        });
    </script>
</body>
</html>