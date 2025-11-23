<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php
    $baseUrl = '/ProjetoNossaHorta08';
    $iconSrc = $baseUrl . '/images/plant.png';
    $titulo_secao = 'Plantio de Alface Americana';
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
            <h2 class="text-success"> Sobre a Alface Americana</h2>
            <p>
                A alface americana (<em>Lactuca sativa</em>) é uma das variedades mais populares de alface, conhecida por suas folhas crocantes e sabor suave. 
                É amplamente utilizada em saladas e sanduíches, sendo uma excelente fonte de fibras, vitaminas A e C, além de possuir baixo teor calórico. 
                Seu cultivo é simples e pode ser feito tanto em hortas caseiras quanto em vasos, desde que receba luz solar direta e solo fértil.
            </p>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Como Plantar Alface Americana — Passo a Passo</h2>
            <ol>
                <li><strong>Escolha das sementes:</strong> opte por sementes de alface americana de boa procedência e dentro do prazo de validade.</li>
                <li><strong>Local:</strong> escolha um local com boa luminosidade, que receba sol por pelo menos 4 a 6 horas por dia.</li>
                <li><strong>Solo:</strong> o solo deve ser leve, fértil e bem drenado, rico em matéria orgânica.</li>
                <li><strong>Plantio:</strong> plante as sementes em bandejas ou diretamente no solo, a uma profundidade de cerca de 1 cm.</li>
                <li><strong>Irrigação:</strong> mantenha o solo sempre úmido, mas evite o encharcamento para não apodrecer as raízes.</li>
                <li><strong>Colheita:</strong> a colheita pode ser feita de 60 a 80 dias após o plantio, quando as cabeças estiverem bem formadas.</li>
            </ol>
        </div>

        <div class="card shadow-sm p-4 mb-4 border-success">
            <h2 class="text-success"> Vídeo: Como Plantar Alface Americana Passo a Passo</h2>
            <p>Assista ao vídeo abaixo para aprender o processo completo de plantio:</p>

            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/6Mw7A2OLWm4?si=P_dPV429Nnpj5qMs"
                    title="Como Plantar Alface Americana Passo a Passo"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="card shadow-sm p-4 mb-5 border-success">
            <h2 class="text-success"> Dicas Extras</h2>
            <ul>
                <li>Evite plantar em períodos de muito calor, pois a alface prefere temperaturas amenas.</li>
                <li>Adube o solo a cada 15 dias com composto orgânico ou húmus de minhoca.</li>
                <li>Retire as ervas daninhas que competem por nutrientes e luz.</li>
                <li>Regue preferencialmente no início da manhã ou no final da tarde.</li>
            </ul>
        </div>
    </div>

</body>
</html>
