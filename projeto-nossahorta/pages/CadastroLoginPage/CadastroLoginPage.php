<?php
// definir base e src antes do head (config.php removido)
if (!isset($baseUrl)) { $baseUrl = '/ProjetoNossaHorta10'; }
$iconSrc = '../../images/plant.png';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesse Nossa Horta</title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc, ENT_QUOTES) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= htmlspecialchars('/css/style.css', ENT_QUOTES) ?>">
    <link rel="stylesheet" href="/ProjetoNossaHorta02/css/navs.css">
    <style>
        /* Estilos adicionais para os botões */
        .btn-option {
            font-size: 1.5rem;
            font-weight: 700;
            padding: 1.5rem 3rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem; /* Espaçamento entre os botões */
            transition: all 0.3s ease;
        }
        .btn-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php
    // Mantive o include do Nav, caso ele seja necessário no topo da página
    require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php';
    ?>
    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card shadow-lg border-success rounded-4" style="max-width: 450px; width:100%; padding:3rem 2rem;">
            <h1 class="text-success text-center fw-bold mb-5" style="font-size:2.2rem;">Bem-vindo(a) à Nossa Horta 🌱</h1>

            <div class="d-grid gap-3">
                <a href="../LoginPage/LoginPage.php" class="btn btn-success btn-option">
                    Entrar (Login)
                </a>

                <a href="../CadastroPage/CadastroPage.php" class="btn btn-outline-success btn-option">
                    Criar Conta (Cadastro)
                </a>
            </div>

            <p class="text-center text-muted mt-4">
                Já é cliente? Clique em Entrar. Novo por aqui? Clique em Criar Conta.
            </p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>