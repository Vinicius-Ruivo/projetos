<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Tomate';

    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_secao) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="frutas.css">
</head>
<body>


    <div class="main-content container my-4">
        <a href="../frutas.php" class="btn-principal mb-4">Voltar</a>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success">  Sobre o Tomate</h2>
            <p>
                O tomateiro (<em>Solanum lycopersicum</em>) é uma das hortaliças mais cultivadas no mundo, apreciado por seu sabor e versatilidade na culinária.
                Rico em vitaminas A, C e antioxidantes como o licopeno, o tomate pode ser cultivado tanto em hortas quanto em vasos grandes, desde que receba bastante sol e regas regulares.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success">  Como Plantar Tomate — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha da muda ou semente:</strong> prefira variedades adaptadas ao seu clima (como tomate-cereja ou italiano).</li>
                <li><strong>Local:</strong> o tomateiro precisa de sol direto por pelo menos 6 horas diárias.</li>
                <li><strong>Solo:</strong> use terra fértil e leve, rica em matéria orgânica e bem drenada.</li>
                <li><strong>Plantio:</strong> plante as sementes ou mudas deixando cerca de 40 cm de distância entre cada planta.</li>
                <li><strong>Irrigação:</strong> mantenha o solo úmido, mas evite molhar as folhas para não atrair fungos.</li>
                <li><strong>Colheita:</strong> os tomates podem ser colhidos cerca de 90 dias após o plantio, quando estiverem bem vermelhos.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success">  Vídeo: Como Plantar Tomate Passo a Passo</h2>
            <p>Assista ao vídeo abaixo e veja o processo completo:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/SPbbPk3GhlQ"
                    title="Como Plantar Tomate Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success">  Dicas Extras</h2>
            <ul>
                <li>Use estacas ou suportes para manter as plantas eretas e evitar que os frutos toquem o solo.</li>
                <li>Adube a cada 20 dias com composto orgânico ou húmus de minhoca.</li>
                <li>Faça podas leves para retirar galhos secos e folhas amareladas.</li>
                <li>Evite o excesso de umidade, pois o tomateiro é sensível a fungos e pragas.</li>
            </ul>
        </div>
    </div>

</body>
</html>
