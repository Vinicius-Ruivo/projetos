<?php
// Usa inicialização padronizada de sessão
require_once dirname(__DIR__, 2) . '/session_init.php';

// Definir base do projeto de forma consistente (evita dependência de config removido)


// Incluir o arquivo de configuração do banco de dados
require_once dirname(__DIR__, 2) . '/config/database.php';

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['pwd'];

    // Buscar o usuário no banco de dados pelo e-mail
    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Usuário encontrado, verificar a senha
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            // Senha correta, iniciar a sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nome'];
            
            // Redirecionar para a página principal (usar base explícita)
            header('Location: ' . $baseUrl . '/index.php');
            exit();
        } else {
            $_SESSION['msg_error'] = 'E-mail ou senha incorretos.';
            header('Location: ' . $baseUrl . '/pages/LoginPage/LoginPage.php');
            exit();
        }
    } else {
        $_SESSION['msg_error'] = 'E-mail ou senha incorretos.';
        header('Location: ' . $baseUrl . '/pages/LoginPage/LoginPage.php');
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // Se o arquivo for acessado diretamente sem um POST, redireciona para a página de login
    header('Location: ' . $baseUrl . '/pages/LoginPage/LoginPage.php');
    exit();
}
?>
