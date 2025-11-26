<?php
// cadastro.php - Processa o formulário de cadastro e salva no banco de dados

// Configurações de cabeçalho para CORS e JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configuração de timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações do banco de dados
$host = '127.0.0.1';
$dbname = 'lunma_modas';
$username = 'root'; // Altere conforme sua configuração
$password = ''; // Altere conforme sua configuração

try {
    // Conexão com o banco de dados
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verifica se é uma requisição POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }
    
    // Coleta e valida os dados do formulário
    $nome_completo = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $senha = $_POST['senha'] ?? '';
    
    // Validações
    $errors = [];
    
    if (empty($nome_completo) || strlen($nome_completo) < 2) {
        $errors[] = 'Nome completo é obrigatório e deve ter pelo menos 2 caracteres';
    }
    
    if (!$email) {
        $errors[] = 'E-mail inválido';
    }
    
    if (empty($telefone)) {
        $errors[] = 'Telefone é obrigatório';
    }
    
    // Limpa o telefone (remove caracteres não numéricos)
    $telefone_limpo = preg_replace('/\D/', '', $telefone);
    if (strlen($telefone_limpo) < 10 || strlen($telefone_limpo) > 11) {
        $errors[] = 'Telefone inválido';
    }
    
    if (empty($senha) || strlen($senha) < 6) {
        $errors[] = 'Senha é obrigatória e deve ter pelo menos 6 caracteres';
    }
    
    // Se houver erros, retorna erro
    if (!empty($errors)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro de validação: ' . implode(', ', $errors)
        ]);
        exit;
    }
    
    // Verifica se o e-mail já existe
    $sql_verifica = "SELECT id FROM usuarios WHERE email = :email";
    $stmt_verifica = $pdo->prepare($sql_verifica);
    $stmt_verifica->execute([':email' => $email]);
    
    if ($stmt_verifica->fetch()) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Este e-mail já está cadastrado. Use outro e-mail ou faça login.'
        ]);
        exit;
    }
    
    // Hash da senha usando bcrypt
    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);
    
    // Prepara a query de inserção
    $sql = "INSERT INTO usuarios (
        nome_completo, 
        email, 
        telefone, 
        senha, 
        data_cadastro, 
        data_atualizacao, 
        aceita_marketing, 
        ativo
    ) VALUES (
        :nome_completo, 
        :email, 
        :telefone, 
        :senha, 
        NOW(), 
        NOW(), 
        1, 
        1
    )";
    
    $stmt = $pdo->prepare($sql);
    
    // Executa a inserção
    $stmt->execute([
        ':nome_completo' => $nome_completo,
        ':email' => $email,
        ':telefone' => $telefone,
        ':senha' => $senha_hash
    ]);
    
    // Verifica se foi inserido com sucesso
    if ($stmt->rowCount() > 0) {
        // Obtém o ID do usuário recém-criado
        $usuario_id = $pdo->lastInsertId();
        
        // Inicia a sessão (opcional - se quiser logar automaticamente)
        session_start();
        $_SESSION['usuario_id'] = $usuario_id;
        $_SESSION['usuario_nome'] = $nome_completo;
        $_SESSION['usuario_email'] = $email;
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Cadastro realizado com sucesso! Redirecionando...',
            'usuario_id' => $usuario_id,
            'usuario_nome' => $nome_completo
        ]);
    } else {
        throw new Exception('Erro ao salvar usuário no banco de dados');
    }
    
} catch (PDOException $e) {
    error_log("Erro de banco de dados: " . $e->getMessage());
    
    // Verifica se é erro de duplicação de e-mail
    if ($e->getCode() == 23000) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Este e-mail já está cadastrado. Use outro e-mail ou faça login.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro no servidor. Tente novamente mais tarde.'
        ]);
    }
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>