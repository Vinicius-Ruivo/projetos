<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Coentro';
    $iconSrc = '../../images/plant.png';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_secao) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="verduras.css">
</head>
<body>
   

    <div class="main-content container my-4">
        <a href="../verduras.php" class="btn-principal mb-4">Voltar</a>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Sobre o Coentro</h2>
            <p>
                O coentro (<em>Coriandrum sativum</em>) é uma erva aromática muito utilizada na culinária brasileira, 
                especialmente em pratos do Norte e Nordeste. Suas folhas e sementes são comestíveis, 
                possuindo sabor marcante e propriedades digestivas e antioxidantes. 
                Além de ser fácil de cultivar, o coentro cresce rapidamente e pode ser plantado em hortas, canteiros ou vasos.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Como Plantar Coentro — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha das sementes:</strong> utilize sementes frescas e de boa procedência para garantir uma boa germinação.</li>
                <li><strong>Local:</strong> escolha um local ensolarado, que receba ao menos 4 horas de luz solar por dia.</li>
                <li><strong>Solo:</strong> o solo deve ser leve, fértil e bem drenado, rico em matéria orgânica.</li>
                <li><strong>Plantio:</strong> semeie diretamente no solo ou vaso, a cerca de 1 cm de profundidade, e cubra levemente com terra.</li>
                <li><strong>Irrigação:</strong> mantenha o solo úmido, regando diariamente, mas sem encharcar.</li>
                <li><strong>Colheita:</strong> o coentro pode ser colhido entre 30 e 45 dias após o plantio, quando as folhas estiverem bem desenvolvidas.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Vídeo: Como Plantar Coentro Passo a Passo</h2>
            <p>Assista ao vídeo abaixo e veja como plantar coentro de forma simples e eficiente:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/vQNk-ZLQ3BI?si=Fqchuu8K16vocxOR"
                    title="Como Plantar Coentro Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success"> Dicas Extras</h2>
            <ul>
                <li>Não transplante as mudas — o coentro prefere ser semeado direto no local definitivo.</li>
                <li>Evite sol excessivo e calor intenso, que podem fazer a planta florescer antes da hora.</li>
                <li>Colha as folhas regularmente para estimular o crescimento de novas brotações.</li>
                <li>Use as sementes secas para temperos ou para novos plantios.</li>
            </ul>
        </div>
    </div>

</body>
</html>
