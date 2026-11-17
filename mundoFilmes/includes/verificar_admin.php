<?php
session_start();

// Verificar se está foi feito o login e se é admin
if (!isset($_SESSION['email']) || !isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    // Redirecionar para a página de login se não for o admin
    header("Location: login.html");
    exit;
}
?>
