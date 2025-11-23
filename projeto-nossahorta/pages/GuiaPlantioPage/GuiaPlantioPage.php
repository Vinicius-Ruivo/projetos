<?php
$iconSrc = '../../images/plant.png';
$titulo_secao = "O que deseja plantar hoje?";
$nome_site = "NossaHorta - guia de plantio";
$subtitulo_site = "A Comunidade de Plantio Doméstico";
$texto_criadores = "Nós somos os criadores por trás do NossaHorta, uma equipe apaixonada por agricultura urbana e sustentabilidade.";
$listPlating = [
    [
        'nome' => 'Legumes',
        'imagem' => '../../images/plantio/legumes.jpg',
        'link' => 'legumes.php'
    ],
    [
        'nome' => 'Frutas',
        'imagem' => '../../images/plantio/frutas.jpg',
        'link' => 'frutas.php'
    ],
    [
        'nome' => 'Verduras',
        'imagem' => '../../images/plantio/verduras.jpg',
        'link' => 'verduras.php'
    ],
];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=TASA+Explorer:wght@400..800&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guia De Plantio</title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="guia.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
    <?php
    
    require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php';
    
    ?>

    <main class="container-main">
        <section class="secao-criadores">
            <h3 class="titulo-criadores"><?= htmlspecialchars($titulo_secao) ?></h3>
<div class="cards-container">
    <?php foreach ($listPlating as $planting): ?>
        <a href="<?= htmlspecialchars($planting['link'] ?? '#') ?>" class="card text-decoration-none">
            <img src="<?= htmlspecialchars($planting['imagem']) ?>" alt="<?= htmlspecialchars($planting['nome']) ?>">
            <h4><?= htmlspecialchars($planting['nome']) ?></h4>
            <p><?= htmlspecialchars($planting['descricao']) ?></p>
        </a>
    <?php endforeach; ?>
</div>

        </section>
    </main>

</body>
</html>
