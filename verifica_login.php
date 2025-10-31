<?php
// verifica_login.php

// Inicia a sessão (se já não estiver iniciada)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verifica se a variável de sessão 'logged_in' existe e é verdadeira
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit(); // Encerra o script para garantir que o resto da página não seja processado
}

// Se o código chegar aqui, o usuário está logado e pode acessar a página.
?>