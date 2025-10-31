<?php
// Inicia a sessão no topo, necessário para futuras verificações de login
session_start(); 

$pageTitle = "Editar Usuário";
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// 1. Conexão com o Banco de Dados
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$id = 0;
$nome = '';
$email = '';
$message = '';
$message_type = '';

// --- Lógica de Processamento do Formulário (POST - UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe e sanitiza os dados
    $id = intval($_POST['id']);
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $nova_senha = $_POST['senha'] ?? ''; // Pega a nova senha (opcional)

    // 🚨 2. LÓGICA DE ATUALIZAÇÃO CONDICIONAL DA SENHA 🚨
    if (!empty($nova_senha)) {
        // Se a senha foi preenchida, ela será atualizada (criptografada)
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        
        // Prepara UPDATE com SENHA
        $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nome, $email, $senha_hash, $id); // 'sssi' -> 3 strings, 1 integer
        
    } else {
        // Se a senha estiver vazia, atualiza apenas nome e email
        
        // Prepara UPDATE sem SENHA
        $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nome, $email, $id); // 'ssi' -> 2 strings, 1 integer
    }
    // -----------------------------------------------------------

    if ($stmt->execute()) {
        $message = "Usuário ID $id atualizado com sucesso!";
        $message_type = "success";
    } else {
        // O erro pode ser causado por e-mail duplicado
        $message = "Erro ao atualizar: " . $stmt->error;
        $message_type = "error";
    }

    $stmt->close();
    
    // Redireciona de volta para a tela principal
    header("Location: index.php?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

// --- Lógica de Carregamento dos Dados (GET - Read/Load) ---
// Verifica se o ID foi passado na URL para carregar os dados
if (isset($_GET['id']) && $_GET['id'] > 0) {
    $id = intval($_GET['id']);

    // Prepara e executa a busca
    $stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nome = $row['nome']; // Variável $nome e $email populada para o formulário
        $email = $row['email'];
    } else {
        // Se o usuário não for encontrado
        $conn->close();
        header("Location: index.php?message=" . urlencode("Usuário não encontrado.") . "&type=error");
        exit();
    }
    $stmt->close();
} else {
    // Se o ID não foi passado na URL
    $conn->close();
    header("Location: index.php?message=" . urlencode("ID de usuário inválido.") . "&type=error");
    exit();
}
// A conexão permanece aberta para ser fechada no final do arquivo

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . " | " . htmlspecialchars($nome); ?></title>
    <link rel="stylesheet" href="editar.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $pageTitle . ": " . htmlspecialchars($nome); ?></h1>
        
        <form action="editar.php" method="post">
            
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            
            <label for="senha">Nova Senha (Deixe vazio para manter a atual):</label>
            <input type="password" id="senha" name="senha" placeholder="Digite a nova senha aqui (opcional)">
            
            <div class="button-group">
                <a href="index.php">Voltar para o Menu Principal</a>
                
                <button type="submit">Salvar Alterações</button>
                
                <a href="index.php">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
// Fecha a conexão após a exibição da página
$conn->close(); 
?>