<?php
$titulo_secao = "Qual fruta gostaria de plantar?";
$nome_site = "NossaHorta - frutas";
$subtitulo_site = "A Comunidade de Plantio Doméstico";
$texto_criadores = "Nós somos os criadores por trás do NossaHorta, uma equipe apaixonada por agricultura urbana e sustentabilidade.";
$iconSrc = '../../images/plant.png';
$listPlating = [
    [
        'nome' => 'Morango',
        'imagem' => '../../images/plantio/morango.jpg',
        'link' => 'fruta/morango.php'
    ],
    [
        'nome' => 'Limão Siciliano',
        'imagem' => '../../images/plantio/limão.jpg',
        'link' => 'fruta/limao.php'
    ],
    [
        'nome' => 'Tomate',
        'imagem' => '../../images/plantio/tomate.jpg',
        'link' => 'fruta/tomate.php'
    ],
];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=TASA+Explorer:wght@400..800&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nome_site) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <link rel="stylesheet" href="guia.css">
</head>
<body>

    <div class="main-content">
        <a class="btn-principal" href="GuiaPlantioPage.php" >voltar</a>
    </div>
    <main class="container-main">
        <section class="secao-criadores">
        <h3 class="titulo-criadores"><?= htmlspecialchars($titulo_secao) ?></h3>
    <div class="cards-container">
    <?php foreach ($listPlating as $planting): ?>
        <a href="<?= htmlspecialchars($planting['link'] ?? '#') ?>" class="card text-decoration-none">
            <img src="<?= htmlspecialchars($planting['imagem']) ?>" alt="<?= htmlspecialchars($planting['nome']) ?>">
            <h4 class="text-decoration-none"><?= htmlspecialchars($planting['nome']) ?></h4>
            <p><?= htmlspecialchars($planting['descricao']) ?></p>
        </a>
    <?php endforeach; ?>
    </div>

        </section>
    </main>
</body>
</html>
