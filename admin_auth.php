<?php
// admin_auth.php - Processa o login do administrador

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
        header('Location: admin_login.php?error=invalid');
        exit;
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("SELECT id, nome, senha, ativo FROM administradores WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($senha, $admin['senha'])) {
            if ($admin['ativo']) {
                // Login bem sucedido
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nome'] = $admin['nome'];
                $_SESSION['admin_email'] = $email;
                $_SESSION['admin_logged_in'] = true;
                
                header('Location: admin-produtos.php');
                exit;
            } else {
                // Conta inativa
                header('Location: admin_login.php?error=inactive');
                exit;
            }
        } else {
            // Credenciais inválidas
            header('Location: admin_login.php?error=invalid');
            exit;
        }
        
    } catch (PDOException $e) {
        error_log("Erro de login: " . $e->getMessage());
        header('Location: admin_login.php?error=server');
        exit;
    }
} else {
    // Se tentar acessar diretamente, redireciona para login
    header('Location: admin_login.php');
    exit;
}
?>
