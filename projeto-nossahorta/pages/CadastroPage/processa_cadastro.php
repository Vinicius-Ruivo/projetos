<?php
require_once dirname(__DIR__, 2) . '/session_init.php';

// Definir base do projeto de forma consistente (evita dependência de config removido)

// Inclui o arquivo de conexão com o banco de dados.
require_once dirname(__DIR__, 2) . '/config/database.php';

// Verifica se o método da requisição é POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Coleta e sanitiza os dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['pwd'];
    $confirma_senha = $_POST['pwd2'];

    // 2. Validação dos dados
    if (!$nome || !$email || !$senha || !$confirma_senha) {
        $_SESSION['msg_error'] = "Por favor, preencha todos os campos.";
        header('Location: ' . '../pages/CadastroPage/CadastroPage.php');
        exit;
    }

    if ($senha !== $confirma_senha) {
        $_SESSION['msg_error'] = "As senhas não coincidem.";
        header('Location: ' .  '../pages/CadastroPage/CadastroPage.php');
        exit;
    }

    if (strlen($senha) < 6) {
        $_SESSION['msg_error'] = "A senha deve ter no mínimo 6 caracteres.";
        header('Location: ' . '../pages/CadastroPage/CadastroPage.php');
        exit;
    }

    // 3. Verifica se o e-mail já está cadastrado
    $stmt = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['msg_error'] = "Este e-mail já está em uso.";
        $stmt->close();
        $conn->close();
        header('Location: ' . '/pages/CadastroPage/CadastroPage.php');
        exit;
    }
    $stmt->close();

    // 4. Criptografa a senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // 5. Insere o novo usuário no banco de dados
    $stmt = $conn->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $nome, $email, $senha_hash);
    
    if ($stmt->execute()) {
        // 6. Redireciona para a página de login com mensagem de sucesso
        $_SESSION['msg_success'] = "Cadastro realizado com sucesso! Faça o login.";
    } else {
        // Em caso de erro na inserção
        $_SESSION['msg_error'] = "Ocorreu um erro ao tentar cadastrar. Tente novamente mais tarde.";
    }

    $stmt->close();
    $conn->close();

    if (isset($_SESSION['msg_success'])) {
        header('Location: ' . '/pages/LoginPage/LoginPage.php');
    } else {
        header('Location: ' . '/pages/CadastroPage/CadastroPage.php');
    }
    exit;

} else {
    // Se o acesso não for via POST, redireciona para a página de cadastro
    header('Location: ' . '/pages/CadastroPage/CadastroPage.php');
    exit;
}
?>
