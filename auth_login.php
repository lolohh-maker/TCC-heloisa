<?php
// auth_login.php - Processa o login do usuário

session_start();

// Configurações do banco de dados
$host = '127.0.0.1';
$dbname = 'lunma_modas';
$username = 'root';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    
    if (!$email || !$senha) {
        header('Location: login.php?error=invalid');
        exit;
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Busca o usuário pelo email
        $stmt = $pdo->prepare("SELECT id, nome_completo, senha, ativo FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verifica se o usuário existe e a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            if ($usuario['ativo']) {
                // Login bem sucedido
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome_completo'];
                $_SESSION['usuario_email'] = $email;
                $_SESSION['logged_in'] = true;
                
                // Redireciona para a página inicial ou para onde o usuário estava
                header('Location: index.php');
                exit;
            } else {
                // Conta inativa
                header('Location: login.php?error=inactive');
                exit;
            }
        } else {
            // Credenciais inválidas
            header('Location: login.php?error=invalid');
            exit;
        }
        
    } catch (PDOException $e) {
        error_log("Erro de login: " . $e->getMessage());
        header('Location: login.php?error=server');
        exit;
    }
} else {
    // Se tentar acessar diretamente, redireciona para login
    header('Location: login.php');
    exit;
}
?>
