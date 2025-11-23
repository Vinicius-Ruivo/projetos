<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Alho';
    $iconSrc = '../../images/plant.png';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_secao) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="../fruta/frutas.css">
</head>
<body>
   

    <div class="main-content container my-4">
        <a href="../legumes.php" class="btn-principal mb-4">Voltar</a>

        <div class="card shadow-sm p-4 mb-4 border-garlic">
            <h2 class="text-garlic"> Sobre o Alho</h2>
            <p>
                O alho (<em>Allium sativum</em>) é uma planta amplamente utilizada na culinária e na medicina natural. 
                Rico em compostos sulfurados, como a alicina, possui propriedades antibacterianas, antifúngicas e antioxidantes.
                Seu cultivo é simples e pode ser feito em pequenas hortas ou vasos, desde que o solo seja fértil e bem drenado.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-garlic">
            <h2 class="text-garlic"> Como Plantar Alho — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha dos bulbos:</strong> use dentes de alho grandes e sadios, sem danos ou brotos.</li>
                <li><strong>Solo:</strong> o solo deve ser leve, bem drenado e rico em matéria orgânica.</li>
                <li><strong>Plantio:</strong> plante cada dente com a ponta virada para cima, a cerca de 3 cm de profundidade e 10 cm entre plantas.</li>
                <li><strong>Local:</strong> o alho precisa de bastante sol — pelo menos 6 horas por dia.</li>
                <li><strong>Irrigação:</strong> regue moderadamente; o excesso de água pode apodrecer os bulbos.</li>
                <li><strong>Colheita:</strong> ocorre de 4 a 6 meses após o plantio, quando as folhas começarem a secar.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-garlic">
            <h2 class="text-garlic"> Vídeo: Como Plantar Alho em Casa</h2>
            <p>Veja o vídeo abaixo e aprenda de forma simples a cultivar alho em casa:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/QInGEVqmsGA?si=PGttyrT4Kh2C448a"
                    title="Como Plantar Alho em Casa"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-garlic">
            <h2 class="text-garlic"> Dicas Extras</h2>
            <ul>
                <li>Evite solos encharcados para não apodrecer os bulbos.</li>
                <li>Não plante alho no mesmo local por dois anos seguidos — isso evita doenças no solo.</li>
                <li>Após colher, deixe o alho secar em local arejado antes de armazenar.</li>
                <li>Guarde os bulbos em local fresco e seco, longe da luz direta.</li>
            </ul>
        </div>
    </div>

</body>
</html>
