<?php
// admin_check.php - Verifica se o administrador está logado

session_start();

// Se não estiver logado, redireciona para o login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Função para logout (pode ser chamada via GET)
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php');
    exit;
}
?>
