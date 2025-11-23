<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Cenoura';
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

        <div class="card shadow-sm p-4 mb-4 border-warning">
            <h2 class="text-warning">  Sobre a Cenoura</h2>
            <p>
                A cenoura (<em>Daucus carota</em>) é uma hortaliça raiz rica em betacaroteno, vitaminas A, C e K, além de fibras e minerais.
                Ela é muito utilizada em saladas, sucos e receitas diversas. O cultivo é simples e pode ser feito em hortas ou vasos fundos,
                desde que o solo seja fofo, bem drenado e receba luz solar direta.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-warning">
            <h2 class="text-warning">  Como Plantar Cenoura — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha das sementes:</strong> utilize sementes de boa qualidade, próprias para a estação.</li>
                <li><strong>Local:</strong> escolha um local ensolarado, com pelo menos 6 horas de sol por dia.</li>
                <li><strong>Solo:</strong> o solo deve ser leve, arenoso e profundo, para que as raízes cresçam retas e saudáveis.</li>
                <li><strong>Plantio:</strong> semeie diretamente no solo, em sulcos de 1 cm de profundidade e 20 cm de distância entre fileiras.</li>
                <li><strong>Irrigação:</strong> mantenha o solo sempre úmido, mas sem encharcar.</li>
                <li><strong>Colheita:</strong> as cenouras podem ser colhidas entre 70 e 90 dias após o plantio, quando atingirem o tamanho desejado.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-warning">
            <h2 class="text-warning">  Vídeo: Como Plantar Cenoura Passo a Passo</h2>
            <p>Veja o vídeo abaixo e aprenda de forma prática como plantar cenouras:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/Ma9mjrhEnfY?si=labP7OBJzis_XbFc"
                    title="Como Plantar Cenoura Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-warning">
            <h2 class="text-warning">  Dicas Extras</h2>
            <ul>
                <li>Evite solos duros ou argilosos, pois dificultam o crescimento das raízes.</li>
                <li>Afrouxe o solo antes do plantio para facilitar o desenvolvimento das cenouras.</li>
                <li>Evite excesso de adubo nitrogenado, que pode causar deformações nas raízes.</li>
                <li>Faça desbastes quando as plantas estiverem com 5 cm, deixando espaço entre elas.</li>
            </ul>
        </div>
    </div>

</body>
</html>
