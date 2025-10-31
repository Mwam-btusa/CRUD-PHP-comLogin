<?php
// logout.php
// Este script é responsável por encerrar a sessão do usuário de forma segura.

// 1. Inicia a sessão APENAS se ela ainda não tiver sido iniciada.
// Isso é uma boa prática para evitar warnings.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Limpa todas as variáveis de sessão
$_SESSION = array();

// 3. Se estiver usando cookies de sessão, destrói o cookie (ID da sessão).
// Isso garante que a sessão seja completamente removida do navegador.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Destrói a sessão no servidor
session_destroy();

// 5. Redireciona o usuário para a página de login, incluindo uma mensagem de sucesso
header("Location: login.php?message=Você foi desconectado com sucesso.&type=success");
exit(); // Encerra o script para garantir o redirecionamento imediato
?>