<?php
// setup_admin_v2.php - Script para criar a tabela de administradores e o primeiro admin

// Configurações do banco de dados
$host = '127.0.0.1';
$dbname = 'lunma_modas';
$username = 'root';
$password = '';

try {
    // Tentar conectar sem o banco de dados para criar se não existir
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar banco de dados se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Banco de dados '$dbname' verificado.<br>";
    
    // Conectar ao banco de dados específico
    $pdo->exec("USE `$dbname`");
    
    // Criar tabela administradores
    $sql = "CREATE TABLE IF NOT EXISTS administradores (
        id INT(11) NOT NULL AUTO_INCREMENT,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        senha VARCHAR(255) NOT NULL,
        ativo TINYINT(1) DEFAULT 1,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    
    $pdo->exec($sql);
    echo "Tabela 'administradores' criada ou já existente.<br>";
    
    // Criar usuário admin padrão
    $email = 'admin@lunnamodas.com';
    $senha = 'admin123'; // Senha padrão
    $nome = 'Administrador Principal';
    
    // Verificar se já existe
    $stmt = $pdo->prepare("SELECT id FROM administradores WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() == 0) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO administradores (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha_hash]);
        
        echo "Usuário admin criado com sucesso!<br>";
        echo "Email: $email<br>";
        echo "Senha: $senha<br>";
    } else {
        echo "Usuário admin já existe.<br>";
    }
    
    echo "<br>Configuração concluída! <a href='admin_login.php'>Ir para Login</a>";
    
} catch (PDOException $e) {
    die("Erro ao configurar banco de dados: " . $e->getMessage());
}
?>
