<?php
session_start();

$pageTitle = "Cadastrar Novo Usuário";
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// Lógica para exibir a mensagem na própria página
$message_display = "";
if (isset($_GET['message']) && isset($_GET['type'])) {
    $msg = htmlspecialchars($_GET['message']);
    $type = htmlspecialchars($_GET['type']);
    $message_display = "<div class='alert $type'>$msg</div>";
}

// Lógica de Processamento do Formulário (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Conecta ao Banco de Dados
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        header("Location: login.php?message=" . urlencode("Erro de conexão com o banco de dados.") . "&type=error");
        exit();
    }

    // 2. Recebe e Sanitiza os dados do formulário
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $senha_digitada = $_POST['senha']; 
    
    // CRIPTOGRAFA A SENHA
    $senha_hash = password_hash($senha_digitada, PASSWORD_DEFAULT);

    // 3. Prepara a Consulta SQL (AGORA COM A COLUNA 'senha')
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");

    // 🚨 VERIFICAÇÃO CRÍTICA DE ERRO APÓS PREPARE 🚨
    // Isto evita o "Fatal error: Call to a member function bind_param() on bool"
    if ($stmt === false) {
        // Se prepare falhar, exibe o erro do MySQL (ex: coluna 'senha' inexistente)
        $error = "Falha ao preparar a consulta SQL. Verifique se as colunas (nome, email, senha) existem na tabela 'usuarios'. Erro do DB: " . $conn->error;
        header("Location: inserir.php?message=" . urlencode($error) . "&type=error");
        $conn->close();
        exit();
    }
    // --------------------------------------------------

    // 4. Bind e Execução
    $stmt->bind_param("sss", $nome, $email, $senha_hash);

    if ($stmt->execute()) {
        $message = "Cadastro realizado com sucesso! Faça login.";
        $message_type = "success";

        header("Location: login.php?message=" . urlencode($message) . "&type=" . $message_type);
        exit();

    } else {
        $message = "Erro ao cadastrar. O e-mail pode já estar em uso. Detalhe: " . $stmt->error;
        $message_type = "error";

        header("Location: inserir.php?message=" . urlencode($message) . "&type=" . $message_type);
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="inserir.css"> 
    
    <style>
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $pageTitle; ?></h1>
        
        <?php echo $message_display; ?>

        <form action="inserir.php" method="post">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
            
            <label for="email">E-mail (Login):</label>
            <input type="email" id="email" name="email" required>
            
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
            
            <div class="button-group">
                <a href="login.php">Voltar para o Login</a>
                <button type="submit">Cadastrar</button>
            </div>
        </form>
    </div>
</body>
</html>