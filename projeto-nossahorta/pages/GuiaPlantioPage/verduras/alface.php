<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Alface';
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
            <h2 class="text-success"> Sobre a Alface</h2>
            <p>
                A alface (<em>Lactuca sativa</em>) é uma hortaliça folhosa muito cultivada e consumida no Brasil, 
                conhecida por suas folhas macias e sabor suave. É rica em fibras, vitaminas A, C e K, 
                além de minerais como ferro e cálcio. Seu cultivo é simples e pode ser feito em hortas caseiras, 
                canteiros ou até em vasos, sendo ideal para quem deseja começar a plantar em casa.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Como Plantar Alface — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha das sementes:</strong> utilize sementes de boa qualidade, preferindo variedades adaptadas ao clima da sua região.</li>
                <li><strong>Local:</strong> plante em local que receba luz solar direta por pelo menos 4 horas diárias.</li>
                <li><strong>Solo:</strong> o solo deve ser fértil, leve e bem drenado, rico em matéria orgânica.</li>
                <li><strong>Plantio:</strong> semeie a cerca de 1 cm de profundidade e mantenha o solo úmido até a germinação.</li>
                <li><strong>Irrigação:</strong> regue diariamente, de preferência no início da manhã ou final da tarde, sem encharcar o solo.</li>
                <li><strong>Colheita:</strong> a colheita ocorre de 45 a 60 dias após o plantio, quando as folhas estiverem bem desenvolvidas.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Vídeo: Como Plantar Alface Passo a Passo</h2>
            <p>Veja no vídeo abaixo um guia completo de plantio e cuidados com a alface:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/uDxYI4eZRNU?si=cwjkJ8xX-PdPEqNE"
                    title="Como Plantar Alface Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success"> Dicas Extras</h2>
            <ul>
                <li>Evite plantar em locais com muito calor direto, pois o excesso de sol pode queimar as folhas.</li>
                <li>Faça adubações orgânicas a cada 15 dias com composto natural ou húmus de minhoca.</li>
                <li>Retire ervas daninhas para evitar competição por nutrientes e água.</li>
                <li>Para folhas mais crocantes, reduza a irrigação dois dias antes da colheita.</li>
            </ul>
        </div>
    </div>

</body>
</html>
