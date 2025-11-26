<?php
// contato.php - Processa o formulário de contato e salva no banco de dados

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
    $assunto = filter_input(INPUT_POST, 'assunto', FILTER_SANITIZE_SPECIAL_CHARS);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);
    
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
    
    if (empty($assunto)) {
        $errors[] = 'Assunto é obrigatório';
    }
    
    if (empty($mensagem) || strlen($mensagem) < 10) {
        $errors[] = 'Mensagem é obrigatória e deve ter pelo menos 10 caracteres';
    }
    
    // Se houver erros, retorna erro
    if (!empty($errors)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro de validação: ' . implode(', ', $errors)
        ]);
        exit;
    }
    
    // Verifica se o usuário está logado (opcional)
    $usuario_id = null;
    // Você pode implementar a verificação de sessão aqui se necessário
    
    // Obtém informações do cliente
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Mapeia os assuntos do formulário para os valores do enum no banco
    $assunto_mapping = [
        'duvida' => 'duvida',
        'trocas' => 'reclamacao', // Mapeia "trocas" para "reclamacao"
        'entrega' => 'duvida',    // Mapeia "entrega" para "duvida"
        'outro' => 'outro'
    ];
    
    $assunto_db = $assunto_mapping[$assunto] ?? 'duvida';
    
    // Prepara a query de inserção
    $sql = "INSERT INTO mensagens_contato (
        nome_completo, 
        email, 
        telefone, 
        assunto, 
        mensagem, 
        status, 
        usuario_id, 
        ip_address, 
        user_agent, 
        data_envio
    ) VALUES (
        :nome_completo, 
        :email, 
        :telefone, 
        :assunto, 
        :mensagem, 
        'nova', 
        :usuario_id, 
        :ip_address, 
        :user_agent, 
        NOW()
    )";
    
    $stmt = $pdo->prepare($sql);
    
    // Executa a inserção
    $stmt->execute([
        ':nome_completo' => $nome_completo,
        ':email' => $email,
        ':telefone' => $telefone,
        ':assunto' => $assunto_db,
        ':mensagem' => $mensagem,
        ':usuario_id' => $usuario_id,
        ':ip_address' => $ip_address,
        ':user_agent' => $user_agent
    ]);
    
    // Verifica se foi inserido com sucesso
    if ($stmt->rowCount() > 0) {
        // Opcional: Enviar e-mail de notificação
        // $this->enviarEmailNotificacao($nome_completo, $email, $assunto, $mensagem);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Mensagem enviada com sucesso! Entraremos em contato em breve.'
        ]);
    } else {
        throw new Exception('Erro ao salvar mensagem no banco de dados');
    }
    
} catch (PDOException $e) {
    error_log("Erro de banco de dados: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro no servidor. Tente novamente mais tarde.'
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>