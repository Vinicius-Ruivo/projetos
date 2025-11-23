<?php
// Usa inicialização padronizada de sessão
require_once dirname(__DIR__, 2) . '/session_init.php';

// definir base e src antes do head (config.php removido)
if (!isset($baseUrl)) { $baseUrl = '/ProjetoNossaHorta10'; }
$iconSrc = '../../images/plant.png';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= htmlspecialchars($iconSrc, ENT_QUOTES) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="<?= htmlspecialchars('/css/style.css', ENT_QUOTES) ?>">
    <link rel="stylesheet" href="/ProjetoNossaHorta02/css/navs.css">

</head>
<body>
                <?php require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php'; ?>

                <?php if (!empty($_SESSION['msg_error']) || !empty($_SESSION['msg_success'])): ?>
                        <div class="container mt-4">
                                <?php if (!empty($_SESSION['msg_error'])): ?>
                                        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['msg_error']) ?></div>
                                <?php unset($_SESSION['msg_error']); endif; ?>
                                <?php if (!empty($_SESSION['msg_success'])): ?>
                                        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['msg_success']) ?></div>
                                <?php unset($_SESSION['msg_success']); endif; ?>
                        </div>
                <?php endif; ?>
        <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
                <div class="card shadow-lg border-success rounded-4" style="max-width: 620px; width:100%; padding:2.5rem 2rem 2rem 2rem;">
                        <form action="processa_cadastro.php" method="POST">
                                <h1 class="text-success text-center fw-bold mb-4" style="font-size:2.2rem;">Cadastro</h1>
                                <div class="mb-3">
                                        <label for="nome" class="form-label text-success fw-semibold">Nome:</label>
                                        <input class="form-control form-control-lg border-success" placeholder="Digite seu nome" type="text" id="nome" name="nome" required>
                                </div>
                                <div class="mb-3">
                                        <label for="email" class="form-label text-success fw-semibold">E-mail:</label>
                                        <input class="form-control form-control-lg border-success" placeholder="seuemail@gmail.com" type="email" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                        <label for="pwd" class="form-label text-success fw-semibold">Senha</label>
                                        <input class="form-control form-control-lg border-success" placeholder="******" type="password" id="pwd" name="pwd" required>
                                </div>
                                <div class="mb-3">
                                        <label for="pwd2" class="form-label text-success fw-semibold">Confirmar Senha</label>
                                        <input class="form-control form-control-lg border-success" placeholder="******" type="password" id="pwd2" name="pwd2" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100 mt-3" style="font-size:1.2rem; font-weight:600; border-radius:0.7rem;">Cadastrar</button>
                        </form>
                </div>
        </div>
</body>
</html>