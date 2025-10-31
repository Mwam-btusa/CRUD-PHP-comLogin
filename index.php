<?php
// 1. INCLUI O ARQUIVO DE VERIFICAÇÃO DE LOGIN
// Se o usuário não estiver logado, este script o redirecionará para login.php
include 'verifica_login.php'; 

// O restante do código só é executado se o usuário estiver logado
// A sessão já está iniciada pelo verifica_login.php

// Título da página
$pageTitle = "Projeto CRUD PHP | Usuários";

// --- Configurações do Banco de Dados ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// --- Conexão com o Banco de Dados ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    // É importante usar 'exit()' após o die() para garantir que a execução pare aqui
    die("Conexão falhou: " . $conn->connect_error);
}

// --- Consulta SQL ---
// Seleciona todos os dados da tabela 'usuarios'
$sql = "SELECT id, nome, email FROM usuarios";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Estilos ajustados para acomodar o botão Sair na área de botões */
        .button.logout {
            background-color: #dc3545; /* Vermelho */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin-left: 15px;
            /* Removido o float: right; para ficar junto com o botão Inserir */
        }
        .header-info {
            /* Mantido para a saudação */
            margin-bottom: 20px;
        }
        .user-greeting {
            font-size: 1em;
            color: #6c757d;
        }
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="header-info">
            <h1><?php echo $pageTitle; ?></h1>
            <span class="user-greeting">Olá, **<?php echo htmlspecialchars($_SESSION['user_nome']); ?>**</span>
        </div>
        
        <hr> 
        
        <?php
        // Verifica se uma mensagem foi passada pela URL (após inserir, editar, excluir ou login)
        if (isset($_GET['message']) && isset($_GET['type'])) {
            $msg = htmlspecialchars($_GET['message']);
            $type = htmlspecialchars($_GET['type']);
            
            // A classe CSS 'alert' e a classe dinâmica ('success' ou 'error')
            echo "<div class='alert $type'>$msg</div>";
        }
        ?>

        <p>
            <a href="inserir.php" class="button primary">Inserir Novo Usuário</a>
            <a href="logout.php" class="button logout">Sair (<?php echo htmlspecialchars($_SESSION['user_nome']); ?>)</a>
        </p>

        <?php
        // --- Exibição dos Dados ---
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr></thead>"; 
            echo "<tbody>";

            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                
                // Coluna 'Ações' com botões para Editar e Excluir
                echo "<td>";
                echo "<a href='editar.php?id=" . $row["id"] . "' class='button edit'>Editar</a> ";
                echo "<a href='crud.php?action=delete&id=" . $row["id"] . "' class='button delete' onclick=\"return confirm('Tem certeza que deseja excluir este usuário?');\">Excluir</a>";
                echo "</td>";

                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='no-results'>Nenhum resultado encontrado.</p>";
        }

        // --- Fechar a Conexão ---
        $conn->close();
        ?>
    </div>
</body>
</html>