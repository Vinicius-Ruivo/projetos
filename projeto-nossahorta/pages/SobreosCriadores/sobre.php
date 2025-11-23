<?php
$iconSrc = '../../images/plant.png';
$titulo_secao = "Quem Somos?";
$nome_site = "NossaHorta";
$subtitulo_site = "A Comunidade de Plantio Doméstico";
$texto_criadores = "Nós somos os criadores por trás do NossaHorta, uma equipe apaixonada por agricultura urbana e sustentabilidade. Nossa iniciativa começou em 2024, com o objetivo principal de fornecer guias práticos e conectar jardineiros de todos os níveis. Nosso compromisso é com a qualidade e a excelência, sempre buscando o melhor conteúdo para sua horta.";


$criadores = [
    [
        'nome' => 'Diogo',
        'funcao' => 'Dev Front-End',
        'descricao' => 'Desenvolvedor Front-End e Back-End  ',
        'imagem' => '../../images/Criadores/diogo.jpeg', 
        'posicao' => 'esquerda' // Padrão: Imagem na esquerda
    ],
    [
        'nome' => 'Marco',
        'funcao' => 'Desenvolvedor e Designer',
        'descricao' => 'Criação da arquitetura do site, Front-End e experiência do usuário. Focado em acessibilidade e performance para uma navegação fluida.',
        'imagem' => '../../images/Criadores/marcoo.png',
        'posicao' => 'direita' // Invertido: Imagem na direita
    ],
    [
        'nome' => 'Pedro',
        'funcao' => 'Gerente de Comunidade',
        'descricao' => 'Cuida da interação com os usuários, moderação do fórum e parcerias. Garante que a comunidade "NossaHorta" seja um espaço acolhedor e informativo.',
        'imagem' => '../../images/Criadores/pedro.jpeg',
        'posicao' => 'esquerda' // Padrão: Imagem na esquerda
    ],

[
        'nome' => 'Vinicius',
        'funcao' => 'Coordenador',
        'descricao' => 'Gerencia os processos',
        'imagem' => '../../images/Criadores/vinicius.jpeg',
        'posicao' => 'direita' // Invertido: Imagem na direita
    ],

        [
        'nome' => 'Vitor',
        'funcao' => 'Auxiliar',
        'descricao' =>' Front-End',
        'imagem' => '../../images/Criadores/vitor.jpeg',
        'posicao' => 'esquerda' // Invertido: Imagem na direita
    ],
    [
        'nome' => 'Gabriel',
        'funcao' => 'Desenvolvedor Back-End',
        'descricao' => 'Back-End',
        'imagem' => '../../images/Criadores/gabriel.jpeg',
        'posicao' => 'direita' // Padrão: Imagem na esquerda
    ],

[
        'nome' => 'Albas',
        'funcao' => 'Desenvolvedor',
        'descricao' => 'Front-End e Back-End',
        'imagem' => '../../images/Criadores/albas.jpeg',
        'posicao' => 'esquerda' // Invertido: Imagem na direita
    ],

     [
        'nome' => 'Guilherme',
        'funcao' => 'Desenvolvedor Back-End, Front-End e desenvolvedor UX',
        'descricao' => 'Back-End',
        'imagem' => '../../images/Criadores/guilherme.jpeg',
        'posicao' => 'direita' // Padrão: Imagem na esquerda
    ],

     [
        'nome' => 'Bruno',
        'funcao' => 'Desenvolvedor Back e Front-End',
        'descricao' => 'Back-End e Front-End',
        'imagem' => '../..
        .........................................................................................
        /images/Criadores/bruno.jpeg',
        'posicao' => 'esquerda'                      
    ],

];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <title>Criadores</title>
    <link rel="stylesheet" href="../SobreosCriadores/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php
  require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php';
  ?>
  <div class = "container-main">
    <section class="secao-sobre">
        <div class="container-principal">
    
            </div>
            
        </div>
    </section>
    
 <section class="secao-criadores">
        <h3 class="titulo-criadores">Conheça Nossos Criadores</h3>
        
        <?php foreach ($criadores as $criador): ?>
            <?php 
                $class_reversa = $criador['posicao'] == 'direita' ? ' criador-reverse' : '';
            ?>
            <div class="bloco-criador<?= $class_reversa ?>">
                <div class="criador-imagem">
                    <img src="<?= htmlspecialchars($criador['imagem']); ?>" alt="Foto de <?= htmlspecialchars($criador['nome']); ?>">
                </div>
                <div class="criador-descricao">
                    <h4><?= htmlspecialchars($criador['nome']); ?> - <?= htmlspecialchars($criador['funcao']); ?></h4>
                    <p><?= htmlspecialchars($criador['descricao']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
</body>
</html>