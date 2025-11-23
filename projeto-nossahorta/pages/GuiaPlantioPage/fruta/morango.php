<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Morango';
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
            <h2 class="text-success">  Sobre o Morango</h2>
            <p>
                O morangueiro (<em>Fragaria × ananassa</em>) é uma planta rasteira cultivada por seus frutos saborosos e ricos em vitamina C.
                Além de delicioso, o morango é uma excelente opção para cultivo doméstico, pois se adapta bem a vasos, jardineiras e pequenas hortas.
                Seu cultivo é simples, exigindo atenção à luminosidade, irrigação e solo bem drenado.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success">  Como Plantar Morango — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha da muda:</strong> prefira mudas saudáveis e com folhas verdes vibrantes.</li>
                <li><strong>Local:</strong> o morango gosta de sol direto por pelo menos 4 a 6 horas por dia.</li>
                <li><strong>Solo:</strong> use substrato fértil, leve e rico em matéria orgânica, com boa drenagem.</li>
                <li><strong>Plantio:</strong> plante as mudas deixando espaço de cerca de 20 cm entre elas.</li>
                <li><strong>Irrigação:</strong> mantenha o solo sempre úmido, mas sem encharcar.</li>
                <li><strong>Colheita:</strong> os morangos podem ser colhidos cerca de 3 meses após o plantio, quando estiverem bem vermelhos.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success">  Vídeo: Como Plantar Morango Passo a Passo</h2>
            <p>Assista ao vídeo abaixo e veja o processo completo:</p>

            <div class="video-container">
               <iframe 
                 src="https://www.youtube.com/embed/8DW7_mZvzbk?si=DWvzOYk9BDAShcUR"
                 title="Como Plantar Morango Passo a Passo"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                 allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success">  Dicas Extras</h2>
            <ul>
                <li>Evite molhar diretamente as folhas e frutos durante a rega para prevenir fungos.</li>
                <li>Adube a cada 30 dias com composto orgânico ou húmus de minhoca.</li>
                <li>Retire folhas secas e frutos estragados para estimular novos crescimentos.</li>
                <li>Proteja os morangos de pragas com telas ou redes finas.</li>
            </ul>
        </div>
    </div>

</body>
</html>
