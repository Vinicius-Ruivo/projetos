<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Pimentão';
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

        <div class="card shadow-sm p-4 mb-4 border-pepper">
            <h2 class="text-pepper"> Sobre o Pimentão</h2>
            <p>
                O pimentão (<em>Capsicum annuum</em>) é uma hortaliça muito popular, rica em vitaminas A, C e antioxidantes. 
                Pode ser encontrado nas cores verde, amarela e vermelha, e é amplamente utilizado em diversas receitas. 
                Seu cultivo é relativamente simples, mas exige calor, luz solar e irrigação controlada.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-pepper">
            <h2 class="text-pepper"> Como Plantar Pimentão — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha das sementes:</strong> opte por variedades adequadas ao clima da sua região.</li>
                <li><strong>Solo:</strong> deve ser fértil, arenoso e bem drenado, com pH entre 5,5 e 6,8.</li>
                <li><strong>Plantio:</strong> plante as sementes em sementeiras e transplante as mudas quando atingirem cerca de 10 cm de altura.</li>
                <li><strong>Local:</strong> escolha um local com pelo menos 6 horas de sol por dia.</li>
                <li><strong>Irrigação:</strong> mantenha o solo sempre úmido, sem encharcar — regue preferencialmente de manhã.</li>
                <li><strong>Colheita:</strong> ocorre de 90 a 120 dias após o plantio, dependendo da variedade e do clima.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-pepper">
            <h2 class="text-pepper"> Vídeo: Como Plantar Pimentão em Casa</h2>
            <p>Assista ao vídeo abaixo e aprenda como cultivar pimentões de forma simples e eficiente:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/EZu6IdVqOYE?si=yiw6_1jNBTu4j0-Z"
                    title="Como Plantar Pimentão em Casa"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-pepper">
            <h2 class="text-pepper"> Dicas Extras</h2>
            <ul>
                <li>Evite temperaturas abaixo de 15°C — o pimentão prefere climas quentes.</li>
                <li>Adube o solo a cada 30 dias com composto orgânico ou adubo rico em potássio.</li>
                <li>Proteja as plantas de ventos fortes e chuvas intensas.</li>
                <li>Colha os frutos maduros para estimular o surgimento de novos.</li>
            </ul>
        </div>
    </div>

</body>
</html>
