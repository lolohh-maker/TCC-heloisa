<?php
// admin-produtos.php - Painel administrativo para gerenciar produtos

// Verificar autenticação
require_once 'admin_check.php';


// Configurações do banco de dados
$host = '127.0.0.1';
$dbname = 'lunma_modas';
$username = 'root';
$password = '';

// Inicializar variáveis
$mensagem = '';
$tipo_mensagem = '';
$produto_editando = null;

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Verificar se é para deletar um produto
        if (isset($_POST['deletar_id'])) {
            $produto_id = $_POST['deletar_id'];
            
            $sql = "DELETE FROM produtos WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$produto_id]);
            
            $mensagem = "Produto deletado com sucesso!";
            $tipo_mensagem = "success";
            
        } 
        // Verificar se é para editar um produto
        elseif (isset($_POST['editar_id'])) {
            $produto_id = $_POST['editar_id'];
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = $_POST['preco'] ?? 0;
            $categoria_id = $_POST['categoria_id'] ?? 1;
            $estoque = $_POST['estoque'] ?? 0;
            $imagem_principal = $_POST['imagem_principal'] ?? '';
            $material = $_POST['material'] ?? '';
            $detalhes = $_POST['detalhes'] ?? '';
            $ativo = isset($_POST['ativo']) ? 1 : 0;
            
            $sql = "UPDATE produtos SET 
                    nome = ?, 
                    descricao = ?, 
                    preco = ?, 
                    categoria_id = ?, 
                    estoque = ?, 
                    imagem_principal = ?, 
                    material = ?, 
                    detalhes = ?,
                    ativo = ?,
                    data_criacao = data_criacao
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $descricao, $preco, $categoria_id, $estoque, $imagem_principal, $material, $detalhes, $ativo, $produto_id]);
            
            $mensagem = "Produto atualizado com sucesso!";
            $tipo_mensagem = "success";
            
        }
        // Cadastrar novo produto
        else {
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = $_POST['preco'] ?? 0;
            $categoria_id = $_POST['categoria_id'] ?? 1;
            $estoque = $_POST['estoque'] ?? 0;
            $imagem_principal = $_POST['imagem_principal'] ?? '';
            $material = $_POST['material'] ?? '';
            $detalhes = $_POST['detalhes'] ?? '';
            
            $sql = "INSERT INTO produtos (nome, descricao, preco, categoria_id, estoque, imagem_principal, material, detalhes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $descricao, $preco, $categoria_id, $estoque, $imagem_principal, $material, $detalhes]);
            
            $mensagem = "Produto cadastrado com sucesso!";
            $tipo_mensagem = "success";
        }
        
    } catch (PDOException $e) {
        $mensagem = "Erro ao processar solicitação: " . $e->getMessage();
        $tipo_mensagem = "error";
    }
}

// Verificar se é para carregar um produto para edição
if (isset($_GET['editar'])) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $produto_id = $_GET['editar'];
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$produto_id]);
        $produto_editando = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        $mensagem = "Erro ao carregar produto: " . $e->getMessage();
        $tipo_mensagem = "error";
    }
}

// Buscar categorias e produtos existentes
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buscar categorias
    $stmt_categorias = $pdo->query("SELECT id, nome FROM categorias WHERE ativo = 1");
    $categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);
    
    // Buscar produtos
    $stmt_produtos = $pdo->query("
        SELECT p.*, c.nome as categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        ORDER BY p.data_criacao DESC
    ");
    $produtos = $stmt_produtos->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $categorias = [];
    $produtos = [];
    error_log("Erro ao buscar dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Lunna Modas Modesta</title>
    <style>
        :root {
            --primary-color: #eebbbb;
            --secondary-color: #fbd5e5;
            --light-color: #ffffff;
            --dark-color: #333;
            --shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: var(--dark-color);
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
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
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .nav-btn {
            background-color: white;
            color: #000;
            text-decoration: none;
            font-weight: 600;
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background-color: rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
        }

        .nav-btn-logout {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .nav-btn-logout:hover {
            background-color: #f5c6cb;
        }

        .admin-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }

        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }
        }

        .form-section, .list-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--light-color);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-group input {
            width: auto;
        }

        .button {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .button-cancel {
            background: #6c757d;
            margin-top: 0.5rem;
        }

        .button-cancel:hover {
            background: #5a6268;
        }

        .notification {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .product-list {
            max-height: 600px;
            overflow-y: auto;
        }

        .product-item {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #f9f9f9;
        }

        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .product-name {
            font-weight: 600;
            color: var(--dark-color);
            flex: 1;
        }

        .product-price {
            color: var(--primary-color);
            font-weight: 700;
        }

        .product-category {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .product-status {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-ativo {
            background: #d4edda;
            color: #155724;
        }

        .status-inativo {
            background: #f8d7da;
            color: #721c24;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-small {
            padding: 0.3rem 0.8rem;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background: #4CAF50;
            color: white;
        }

        .btn-edit:hover {
            background: #45a049;
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: #da190b;
        }

        /* Modal de confirmação */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            text-align: center;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .btn-confirm {
            background: #f44336;
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-confirm:hover {
            background: #da190b;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        .product-image-small {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 1rem;
        }

        .product-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .edit-badge {
            background: #4CAF50;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 0.5rem;
            border-radius: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">𝐋𝐮𝐧𝐧𝐚 𝐌𝐨𝐝𝐚𝐬 - Admin</div>
                <div class="nav-buttons">
                    <a href="produtos.php" class="nav-btn">🏠 Voltar à Loja</a>
                    <a href="admin_check.php?logout=true" class="nav-btn nav-btn-logout">🚪 Sair</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if (!empty($mensagem)): ?>
            <div class="notification <?= $tipo_mensagem ?>">
                <?= $mensagem ?>
            </div>
        <?php endif; ?>

        <div class="admin-container">
            <!-- Formulário de Cadastro/Edição -->
            <div class="form-section">
                <div class="form-header">
                    <h2>
                        <?= $produto_editando ? 'Editar Produto' : 'Cadastrar Novo Produto' ?>
                    </h2>
                    <?php if ($produto_editando): ?>
                        <span class="edit-badge">Editando: <?= htmlspecialchars($produto_editando['nome']) ?></span>
                    <?php endif; ?>
                </div>
                
                <form method="POST" action="">
                    <?php if ($produto_editando): ?>
                        <input type="hidden" name="editar_id" value="<?= $produto_editando['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nome">Nome do Produto</label>
                        <input type="text" id="nome" name="nome" 
                               value="<?= $produto_editando ? htmlspecialchars($produto_editando['nome']) : '' ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" required><?= $produto_editando ? htmlspecialchars($produto_editando['descricao']) : '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="preco">Preço (R$)</label>
                        <input type="number" id="preco" name="preco" step="0.01" min="0" 
                               value="<?= $produto_editando ? number_format($produto_editando['preco'], 2, '.', '') : '' ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="categoria_id">Categoria</label>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">Selecione uma categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" 
                                    <?= ($produto_editando && $produto_editando['categoria_id'] == $categoria['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="estoque">Estoque</label>
                        <input type="number" id="estoque" name="estoque" min="0" 
                               value="<?= $produto_editando ? $produto_editando['estoque'] : '0' ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="imagem_principal">URL da Imagem</label>
                        <input type="url" id="imagem_principal" name="imagem_principal" 
                               value="<?= $produto_editando ? htmlspecialchars($produto_editando['imagem_principal']) : '' ?>" 
                               required>
                        <img id="preview" src="" alt="Preview" class="preview-image">
                    </div>

                    <div class="form-group">
                        <label for="material">Material</label>
                        <input type="text" id="material" name="material" 
                               value="<?= $produto_editando ? htmlspecialchars($produto_editando['material']) : '' ?>" 
                               placeholder="Ex: 100% Algodão, Viscose, etc.">
                    </div>

                    <div class="form-group">
                        <label for="detalhes">Detalhes Adicionais</label>
                        <textarea id="detalhes" name="detalhes" 
                                  placeholder="Informações sobre cuidados, composição, etc."><?= $produto_editando ? htmlspecialchars($produto_editando['detalhes']) : '' ?></textarea>
                    </div>

                    <?php if ($produto_editando): ?>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="ativo" name="ativo" 
                                       <?= $produto_editando['ativo'] ? 'checked' : '' ?>>
                                <label for="ativo">Produto ativo</label>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="button">
                        <?= $produto_editando ? 'Atualizar Produto' : 'Cadastrar Produto' ?>
                    </button>

                    <?php if ($produto_editando): ?>
                        <a href="admin-produtos.php" class="button button-cancel" style="text-decoration: none; text-align: center;">
                            Cancelar Edição
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Lista de Produtos -->
            <div class="list-section">
                <h2>Produtos Cadastrados (<?= count($produtos) ?>)</h2>
                <div class="product-list">
                    <?php if (!empty($produtos)): ?>
                        <?php foreach ($produtos as $produto): ?>
                            <div class="product-item">
                                <div class="product-info">
                                    <img src="<?= htmlspecialchars($produto['imagem_principal']) ?>" 
                                         alt="<?= htmlspecialchars($produto['nome']) ?>" 
                                         class="product-image-small"
                                         onerror="this.src='https://via.placeholder.com/60x60?text=Imagem'">
                                    <div style="flex: 1;">
                                        <div class="product-header">
                                            <div class="product-name"><?= htmlspecialchars($produto['nome']) ?></div>
                                            <div class="product-price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></div>
                                        </div>
                                        <div class="product-category">
                                            <?= htmlspecialchars($produto['categoria_nome']) ?> • 
                                            Estoque: <?= $produto['estoque'] ?> •
                                            <span class="product-status <?= $produto['ativo'] ? 'status-ativo' : 'status-inativo' ?>">
                                                <?= $produto['ativo'] ? 'Ativo' : 'Inativo' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <p style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem;">
                                    <?= htmlspecialchars(substr($produto['descricao'], 0, 100)) ?>...
                                </p>
                                <div class="product-actions">
                                    <a href="?editar=<?= $produto['id'] ?>" class="btn-small btn-edit">Editar</a>
                                    <button class="btn-small btn-delete" onclick="confirmarDelete(<?= $produto['id'] ?>, '<?= htmlspecialchars($produto['nome']) ?>')">Excluir</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Nenhum produto cadastrado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Delete -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Confirmar Exclusão</h3>
            <p id="deleteMessage">Tem certeza que deseja excluir este produto?</p>
            <form id="deleteForm" method="POST" action="">
                <input type="hidden" name="deletar_id" id="deleteProductId">
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                    <button type="submit" class="btn-confirm">Sim, Excluir</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functions
        const modal = document.getElementById('deleteModal');
        const deleteMessage = document.getElementById('deleteMessage');
        const deleteForm = document.getElementById('deleteForm');
        const deleteProductId = document.getElementById('deleteProductId');

        function confirmarDelete(produtoId, produtoNome) {
            deleteMessage.textContent = `Tem certeza que deseja excluir o produto "${produtoNome}"? Esta ação não pode ser desfeita.`;
            deleteProductId.value = produtoId;
            modal.style.display = 'block';
        }

        function fecharModal() {
            modal.style.display = 'none';
        }

        // Preview da imagem
        const imagemInput = document.getElementById('imagem_principal');
        const preview = document.getElementById('preview');

        imagemInput.addEventListener('change', function(e) {
            const url = this.value;
            if (url) {
                preview.src = url;
                preview.style.display = 'block';
                
                // Testar se a imagem carrega
                preview.onload = function() {
                    preview.style.display = 'block';
                };
                
                preview.onerror = function() {
                    preview.style.display = 'none';
                    alert('Não foi possível carregar a imagem. Verifique a URL.');
                };
            } else {
                preview.style.display = 'none';
            }
        });

        // Carregar preview se já houver uma imagem
        window.addEventListener('DOMContentLoaded', function() {
            const url = imagemInput.value;
            if (url) {
                preview.src = url;
                preview.style.display = 'block';
            }
        });

        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            if (event.target === modal) {
                fecharModal();
            }
        }

        // Validação do formulário
        document.querySelector('form').addEventListener('submit', function(e) {
            const preco = document.getElementById('preco').value;
            const estoque = document.getElementById('estoque').value;
            const imagem = document.getElementById('imagem_principal').value;
            
            if (parseFloat(preco) <= 0) {
                alert('O preço deve ser maior que zero.');
                e.preventDefault();
                return;
            }
            
            if (parseInt(estoque) < 0) {
                alert('O estoque não pode ser negativo.');
                e.preventDefault();
                return;
            }

            if (!imagem) {
                alert('A URL da imagem é obrigatória.');
                e.preventDefault();
                return;
            }
        });

        // Auto-fechar notificação após 5 segundos
        <?php if (!empty($mensagem)): ?>
            setTimeout(() => {
                const notification = document.querySelector('.notification');
                if (notification) {
                    notification.style.opacity = '0';
                    notification.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => notification.remove(), 500);
                }
            }, 5000);
        <?php endif; ?>

        // Rolar para o formulário quando estiver editando
        <?php if ($produto_editando): ?>
            document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
        <?php endif; ?>
    </script>
</body>
</html>