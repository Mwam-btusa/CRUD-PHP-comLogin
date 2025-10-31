<?php
// Inicia a sessão no topo da página
session_start();

// Configurações do Banco de Dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$error_message = "";
$success_message = ""; 

// --- Verifica se há mensagens na URL (ex: após um cadastro ou logout) ---
if (isset($_GET['message']) && isset($_GET['type'])) {
    $msg = htmlspecialchars($_GET['message']);
    $type = htmlspecialchars($_GET['type']);
    if ($type === 'success') {
        $success_message = $msg;
    } else {
        $error_message = $msg;
    }
}

// 1. Processa o formulário quando for enviado (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $senha_digitada = $_POST['senha'];

    // Consulta para buscar o usuário pelo email
    $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";

    // Usando Prepared Statements para segurança
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $senha_hash = $user['senha'];

        // 2. Verifica a senha usando o hash
        if (password_verify($senha_digitada, $senha_hash)) {
            // Login bem-sucedido!
            
            // 3. Inicia a sessão e armazena os dados do usuário
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            
            // 4. Redireciona para a página principal (index.php do CRUD)
            header("Location: index.php");
            exit();
        } else {
            // Senha incorreta
            $error_message = "Usuário ou senha inválidos.";
        }
    } else {
        // Usuário não encontrado
        $error_message = "Usuário ou senha inválidos.";
    }
    
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Projeto CRUD PHP</title>
    <link rel="stylesheet" href="style.css"> 
    <style> 
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .login-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        .login-box h1 { text-align: center; margin-bottom: 20px; }
        .login-box label { display: block; margin-bottom: 5px; font-weight: bold; }
        .login-box input[type="email"], .login-box input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .login-box button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error-message { color: #dc3545; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; }
        .success-message { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; }

        /* Estilo para o link de Cadastro */
        .login-box a.secondary {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Login</h1>
        
        <?php if ($success_message): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
        </form>

        <a href="inserir.php" class="secondary">Ainda não tem conta? Cadastre-se</a>
    </div>
</body>
</html>