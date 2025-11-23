<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Limão';
    $iconSrc = '../../images/plant.png';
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
            <h2 class="text-success"> Sobre o Limão</h2>
            <p>
                O limoeiro (<em>Citrus limon</em>) é uma árvore frutífera muito popular, conhecida por seus frutos ácidos e refrescantes. 
                Além de ser uma excelente fonte de vitamina C, o limão é usado em sucos, temperos e receitas naturais. 
                Cultivar limões em casa é simples e recompensador, exigindo apenas luz solar direta, regas regulares e um solo bem drenado.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Como Plantar Limão — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha da muda:</strong> prefira mudas enxertadas, que produzem mais rápido e com melhor qualidade.</li>
                <li><strong>Local:</strong> plante em local ensolarado, com pelo menos 5 horas de sol por dia.</li>
                <li><strong>Solo:</strong> o solo deve ser fértil, levemente ácido e com boa drenagem.</li>
                <li><strong>Plantio:</strong> abra uma cova de 40 cm e adicione composto orgânico antes de colocar a muda.</li>
                <li><strong>Irrigação:</strong> regue de 2 a 3 vezes por semana, evitando encharcar o solo.</li>
                <li><strong>Colheita:</strong> os frutos costumam surgir de 1 a 2 anos após o plantio, dependendo da variedade.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Vídeo: Como Plantar Limão Passo a Passo</h2>
            <p>Assista ao vídeo abaixo e veja o processo completo:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/F8xSW4dS9V4"
                    title="Como Plantar Limão Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success"> Dicas Extras</h2>
            <ul>
                <li>Evite excesso de água — o limoeiro não tolera solo encharcado.</li>
                <li>Adube a cada dois meses com composto orgânico ou adubo rico em potássio e fósforo.</li>
                <li>Faça podas leves para retirar galhos secos e estimular o crescimento.</li>
                <li>Proteja as folhas contra pragas como pulgões e cochonilhas usando caldas naturais.</li>
            </ul>
        </div>
    </div>

</body>
</html>
