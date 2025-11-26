<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lunna Modas Modesta</title>
    <style>
        /* Estilos anteriores mantidos */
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
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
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

        /* Resto do CSS original mantido */
        /* Cabeçalho Reduzido */
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 1rem 0;
            box-shadow: var(--shadow);
            text-align: center;
            position: relative;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 0.3rem;
        }

        .tagline {
            font-size: 1.4rem;
            opacity: 0.9;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Botões de navegação no cabeçalho - ARREDONDADOS */
        .header-buttons {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            display: flex;
            gap: 10px;
        }

        .header-btn {
            background-color: rgb(255, 255, 255);
            color: rgb(0, 0, 0);
            border: 1px solid rgba(255, 255, 255, 0.288);
            padding: 8px 16px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header-btn:hover {
            background-color: rgb(255, 255, 255);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Indicador de itens no carrinho */
        .cart-count {
            background-color: #ffa2b6;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
        }

        /* Estilos do Carrossel - AUMENTADO */
        .carousel-container {
            position: relative;
            max-width: 100%;
            margin: 0 auto 3rem;
            overflow: hidden;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .carousel {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .carousel-slide {
            min-width: 100%;
            position: relative;
        }

        .carousel-slide img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
        }

        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: white;
            padding: 40px;
            text-align: center;
        }

        .slide-content h3 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .slide-content p {
            font-size: 1.4rem;
            margin-bottom: 25px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            padding: 20px 25px;
            cursor: pointer;
            font-size: 2rem;
            z-index: 10;
            transition: var(--transition);
            border-radius: 50%;
            backdrop-filter: blur(5px);
        }

        .carousel-btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateY(-50%) scale(1.1);
        }

        .prev-btn {
            left: 30px;
        }

        .next-btn {
            right: 30px;
        }

        .carousel-indicators {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 15px;
            z-index: 10;
        }

        .indicator {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid white;
        }

        .indicator.active {
            background: white;
            transform: scale(1.2);
        }

        /* Seção de Banners Adicionais - AUMENTADA */
        .banners-section {
            padding: 3rem 0;
            background: linear-gradient(135deg, #fdf2f2 0%, #fce8f1 100%);
        }

        .section-title {
            text-align: center;
            color: var(--primary-color);
            font-size: 2.8rem;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: var(--primary-color);
            margin: 15px auto;
            border-radius: 2px;
        }

        .banners-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .banner-row {
            display: grid;
            gap: 2rem;
        }

        .banner-row.top-row {
            grid-template-columns: 1fr;
        }

        .banner-row.bottom-row {
            grid-template-columns: repeat(3, 1fr);
        }

        .banner-card {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: var(--transition);
        }

        .banner-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .banner-card.large {
            height: 500px; /* Banner grande aumentado */
        }

        .banner-card.medium {
            height: 350px; /* Banners menores */
        }

        .banner-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .banner-card:hover img {
            transform: scale(1.1);
        }

        .banner-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 30px;
            text-align: center;
        }

        .banner-content h3 {
            font-size: 2.5rem; /* Aumentado para o banner grande */
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .banner-content.medium h3 {
            font-size: 2rem; /* Tamanho menor para banners médios */
        }

        .banner-content p {
            margin-bottom: 20px;
            font-size: 1.3rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .banner-content.medium p {
            font-size: 1.1rem;
        }

        .banner-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Banner de Oferta Especial */
        .special-offer {
            background: linear-gradient(135deg, #ff6b6b, #ffa2b6);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            margin: 4rem 0;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .special-offer::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-20px, -20px) rotate(360deg); }
        }

        .special-offer h2 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .special-offer p {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }

        /* Seções de Conteúdo */
        section {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow);
            padding: 3rem;
            margin: 3rem auto;
            max-width: 1000px;
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--light-color);
            font-size: 2.5rem;
        }

        p {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .button {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 50px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .button-secondary {
            background-color: var(--gray);
            color: var(--dark-color);
        }

        .button-secondary:hover {
            background-color: #e0e0e0;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            padding: 15px;
            width: 100%;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(238, 187, 187, 0.3);
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            padding: 15px;
            margin: 10px 0;
            background-color: var(--gray);
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .product-item {
            background-color: var(--gray);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            transition: var(--transition);
        }

        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .remove-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 15px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .remove-btn:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }

        footer {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            text-align: center;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .notification {
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: center;
            font-size: 1.1rem;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .tagline {
                font-size: 1rem;
            }
            
            .header-buttons {
                position: static;
                transform: none;
                justify-content: center;
                margin-top: 10px;
            }
            
            section {
                padding: 2rem;
                margin: 2rem 20px;
            }
            
            .carousel-slide img {
                height: 300px;
            }
            
            .slide-content h3 {
                font-size: 2rem;
            }
            
            .slide-content p {
                font-size: 1.1rem;
            }
            
            .banner-row.bottom-row {
                grid-template-columns: 1fr;
            }
            
            .banner-card.large {
                height: 350px;
            }
            
            .banner-card.medium {
                height: 250px;
            }
            
            .banner-content h3 {
                font-size: 1.8rem;
            }
            
            .banner-content.medium h3 {
                font-size: 1.6rem;
            }
            
            .special-offer h2 {
                font-size: 2.5rem;
            }
            
            .special-offer p {
                font-size: 1.4rem;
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
    </style>
</head>
<body>
    <!-- Botão de Acessibilidade Fixo -->
    <button class="accessibility-toggle" id="accessibilityToggle" aria-label="Abrir menu de acessibilidade">
        ♿
    </button>

    <!-- Controles de Acessibilidade - MODIFICADO -->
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
            <h1>𝐋𝐮𝐧𝐧𝐚 𝐌𝐨𝐝𝐚𝐬 𝐌𝐨𝐝𝐞𝐬𝐭𝐚</h1>
            <p class="tagline">𝐌𝐨𝐝𝐚 𝐞𝐥𝐞𝐠𝐚𝐧𝐭𝐞 𝐩𝐚𝐫𝐚 𝐦𝐮𝐥𝐡𝐞𝐫𝐞𝐬 𝐦𝐨𝐝𝐞𝐫𝐧𝐚𝐬</p>
            
            <!-- Botões de navegação no cabeçalho - ARREDONDADOS -->
            <div class="header-buttons">
                <a href="produtos.php" class="header-btn">Produtos</a>
                <a href="contatotcc.html" class="header-btn">Contato</a>
                
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <a href="#" class="header-btn">Olá, <?php echo htmlspecialchars(explode(' ', $_SESSION['usuario_nome'])[0]); ?></a>
                    <a href="logout.php" class="header-btn">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="header-btn">Login</a>
                    <a href="cadastro.html" class="header-btn">Cadastro</a>
                <?php endif; ?>
                
                <a href="carrinho.html" class="header-btn">Carrinho <span id="cartCount" class="cart-count">0</span></a>
            </div>
        </div>
    </header>

    <!-- Carrossel de Propaganda - AUMENTADO -->
    <div class="carousel-container">
        <div class="carousel">
            <!-- Slide 1 -->
            <div class="carousel-slide">
                <img src="banner1.png" alt="Moda Feminina - Nova coleção primavera verão com descontos especiais">
                <div class="slide-content">
                    <h3>NOVA COLEÇÃO PRIMAVERA/VERÃO</h3>
                    <p>Descubra as últimas tendências da moda com até 30% de desconto</p>
                    <a href="produtos.php" class="button">COMPRAR AGORA</a>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="carousel-slide">
                <img src="banner2.png" alt="Ofertas Especiais - Frete grátis em compras acima de R$ 100">
                <div class="slide-content">
                    <h3>OFERTAS EXCLUSIVAS</h3>
                    <p>Frete grátis em compras acima de R$ 100,00. Aproveite!</p>
                    <a href="produtos.php" class="button">VER OFERTAS</a>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="carousel-slide">
                <img src="banner3.png" alt="Lançamentos Exclusivos - Novos designs únicos">
                <div class="slide-content">
                    <h3>LANÇAMENTOS EXCLUSIVOS</h3>
                    <p>Confira nossos produtos mais recentes com designs únicos</p>
                    <a href="produtos.php" class="button">DESCOBRIR</a>
                </div>
            </div>
        </div>
        
        <!-- Botões de navegação -->
        <button class="carousel-btn prev-btn" aria-label="Slide anterior">&#10094;</button>
        <button class="carousel-btn next-btn" aria-label="Próximo slide">&#10095;</button>
        
        <!-- Indicadores -->
        <div class="carousel-indicators">
            <div class="indicator active" data-slide="0" aria-label="Slide 1 de 3"></div>
            <div class="indicator" data-slide="1" aria-label="Slide 2 de 3"></div>
            <div class="indicator" data-slide="2" aria-label="Slide 3 de 3"></div>
        </div>
    </div>

    <!-- Seção de Banners Adicionais - AUMENTADA -->
    <div class="banners-section">
        <div class="container">
            <h2 class="section-title">CATEGORIAS EM DESTAQUE</h2>
            <div class="banners-grid">
                <!-- Linha de Cima - Apenas o banner de VESTIDOS -->
                <div class="banner-row top-row">
                    <div class="banner-card large">
                        <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Vestidos Elegantes - Coleção de vestidos para ocasiões especiais">
                        <div class="banner-badge">MAIS VENDIDOS</div>
                        <div class="banner-content">
                            <h3>VESTIDOS ELEGANTES</h3>
                            <p>Para ocasiões especiais e momentos únicos</p>
                            <a href="produtos.php" class="button">VER COLEÇÃO</a>
                        </div>
                    </div>
                </div>
                
                <!-- Linha de Baixo - 3 Banners -->
                <div class="banner-row bottom-row">
                    <!-- Banner 1 -->
                    <div class="banner-card medium">
                        <img src="https://images.unsplash.com/photo-1551163943-3f6a29e39426?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Saias Modestas - Saias midi e longas">
                        <div class="banner-content medium">
                            <h3>SAIAS MODESTAS</h3>
                            <p>Conforto e estilo</p>
                            <a href="produtos.php" class="button">VER MAIS</a>
                        </div>
                    </div>
                    
                    <!-- Banner 2 -->
                    <div class="banner-card medium">
                        <img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Blusas Sociais - Blusas para trabalho e dia a dia">
                        <div class="banner-content medium">
                            <h3>BLUSAS SOCIAIS</h3>
                            <p>Elegância no dia a dia</p>
                            <a href="produtos.php" class="button">VER MAIS</a>
                        </div>
                    </div>
                    
                    <!-- Banner 3 -->
                    <div class="banner-card medium">
                        <img src="https://images.unsplash.com/photo-1618932260643-2b67265569f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Acessórios - Bolsas e cintos">
                        <div class="banner-content medium">
                            <h3>ACESSÓRIOS</h3>
                            <p>O toque final perfeito</p>
                            <a href="produtos.php" class="button">VER MAIS</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Oferta Especial -->
    <div class="container">
        <div class="special-offer">
            <h2>OFERTA RELÂMPAGO</h2>
            <p>Toda a coleção de inverno com 50% de desconto. Só hoje!</p>
            <a href="produtos.php" class="button" style="background: white; color: var(--primary-color);">APROVEITAR AGORA</a>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Lunna Modas Modesta. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        // Script do Carrossel
        const slides = document.querySelectorAll('.carousel-slide');
        const nextBtn = document.querySelector('.next-btn');
        const prevBtn = document.querySelector('.prev-btn');
        const indicators = document.querySelectorAll('.indicator');
        let currentSlide = 0;
        const totalSlides = slides.length;
        let slideInterval;

        // Função para mostrar slide específico
        function showSlide(index) {
            // Ajustar índice se estiver fora dos limites
            if (index < 0) {
                currentSlide = totalSlides - 1;
            } else if (index >= totalSlides) {
                currentSlide = 0;
            } else {
                currentSlide = index;
            }

            // Mover o carrossel
            const carousel = document.querySelector('.carousel');
            carousel.style.transform = `translateX(-${currentSlide * 100}%)`;

            // Atualizar indicadores
            indicators.forEach((indicator, i) => {
                if (i === currentSlide) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.remove('active');
                }
            });
        }

        // Próximo slide
        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        // Slide anterior
        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        // Event Listeners para botões
        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetInterval();
        });

        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetInterval();
        });

        // Event Listeners para indicadores
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                showSlide(index);
                resetInterval();
            });
        });

        // Autoplay
        function startInterval() {
            slideInterval = setInterval(nextSlide, 5000); // Muda a cada 5 segundos
        }

        function resetInterval() {
            clearInterval(slideInterval);
            startInterval();
        }

        // Iniciar autoplay
        startInterval();

        // Funções de Acessibilidade
        const accessibilityToggle = document.getElementById('accessibilityToggle');
        const accessibilityControls = document.getElementById('accessibilityControls');
        const closeAccessibility = document.getElementById('closeAccessibility');
        const audioStatus = document.getElementById('audioStatus');
        const audioToggle = document.getElementById('audioToggle');

        let audioEnabled = false;
        let highContrastEnabled = false;
        let fontSize = 16;

        // Abrir menu
        accessibilityToggle.addEventListener('click', () => {
            accessibilityControls.classList.add('show');
            accessibilityToggle.style.display = 'none';
        });

        // Fechar menu
        closeAccessibility.addEventListener('click', () => {
            accessibilityControls.classList.remove('show');
            accessibilityToggle.style.display = 'flex';
        });

        // Alternar Descrição por Áudio
        function toggleAudioDescription() {
            audioEnabled = !audioEnabled;
            if (audioEnabled) {
                audioStatus.textContent = "Áudio: Ativado";
                audioStatus.style.color = "green";
                audioToggle.style.background = "var(--secondary-color)";
                speak("Descrição por áudio ativada. Navegue pelos elementos para ouvir.");
            } else {
                audioStatus.textContent = "Áudio: Desativado";
                audioStatus.style.color = "var(--dark-color)";
                audioToggle.style.background = "var(--primary-color)";
                window.speechSynthesis.cancel();
            }
        }

        // Função de fala
        function speak(text) {
            if (audioEnabled && text) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'pt-BR';
                window.speechSynthesis.speak(utterance);
            }
        }

        // Ler todo o conteúdo da página
        function readPageContent() {
            if (!audioEnabled) {
                alert("Ative a descrição por áudio primeiro!");
                return;
            }
            
            const content = document.body.innerText;
            speak(content);
        }

        // Aumentar Fonte
        function increaseFontSize() {
            if (fontSize < 24) {
                fontSize += 2;
                document.body.style.fontSize = fontSize + 'px';
            }
        }

        // Diminuir Fonte
        function decreaseFontSize() {
            if (fontSize > 12) {
                fontSize -= 2;
                document.body.style.fontSize = fontSize + 'px';
            }
        }

        // Alto Contraste
        function toggleHighContrast() {
            highContrastEnabled = !highContrastEnabled;
            if (highContrastEnabled) {
                document.body.style.backgroundColor = '#000';
                document.body.style.color = '#fff';
                document.documentElement.style.setProperty('--primary-color', '#ff00ff');
                document.documentElement.style.setProperty('--secondary-color', '#00ffff');
                document.documentElement.style.setProperty('--light-color', '#000');
                document.documentElement.style.setProperty('--dark-color', '#fff');
                document.documentElement.style.setProperty('--white', '#000');
                document.documentElement.style.setProperty('--gray', '#333');
            } else {
                document.body.style.backgroundColor = '';
                document.body.style.color = '';
                document.documentElement.style.removeProperty('--primary-color');
                document.documentElement.style.removeProperty('--secondary-color');
                document.documentElement.style.removeProperty('--light-color');
                document.documentElement.style.removeProperty('--dark-color');
                document.documentElement.style.removeProperty('--white');
                document.documentElement.style.removeProperty('--gray');
            }
        }

        // Adicionar eventos de hover para leitura
        document.querySelectorAll('h1, h2, h3, p, a, button').forEach(element => {
            element.addEventListener('mouseenter', () => {
                if (audioEnabled) {
                    speak(element.innerText || element.getAttribute('aria-label') || "Elemento sem descrição");
                    element.style.outline = "2px solid var(--primary-color)";
                }
            });
            
            element.addEventListener('mouseleave', () => {
                element.style.outline = "none";
            });
        });
    </script>
</body>
</html>
