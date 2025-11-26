<?php
// restore_db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = '127.0.0.1';
$dbname = 'lunma_modas';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão OK<br>";

    $sqlFile = 'lunma_modas.sql';
    if (!file_exists($sqlFile)) {
        die("Arquivo SQL não encontrado: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);
    
    // Remove comments
    $sql = preg_replace('/--.*$/m', '', $sql);
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

    // Split by semicolon
    $queries = explode(';', $sql);

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            try {
                $pdo->exec($query);
                echo "Executado: " . substr($query, 0, 50) . "...<br>";
            } catch (PDOException $e) {
                // Ignore "table already exists" errors if any, but here we expect them to be missing
                echo "Erro na query: " . $e->getMessage() . "<br>";
            }
        }
    }
    
    echo "Restauração concluída!";

} catch (PDOException $e) {
    echo "Erro PDO: " . $e->getMessage();
}
?>
