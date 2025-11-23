<?php
// Usa inicialização padronizada de sessão
require_once __DIR__ . '/session_init.php';

// Removido config.php; replicamos lógica simples como em ProjetoNossaHorta09
$iconSrc = '/images/plant.png';
?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NossaHorta</title>
    
    <link rel="icon" href="<?= htmlspecialchars($iconSrc, ENT_QUOTES) ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
  <?php require_once __DIR__ . '/components/Nav/Nav.php'; ?>

  <!-- HERO SECTION -->
  <section class="hero-section text-white text-center text-lg-start d-flex align-items-center">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="display-4 fw-bold mb-4">
          <span>SUA HORTA DOMÉSTICA</span>
          <span>COMEÇA AQUI.</span>
          </h1>
          <p class="lead fw-semibold mb-4">
            Aprenda a plantar, cultivar e colher seus próprios alimentos orgânicos, mesmo com pouco espaço.
          </p>
          <form class="d-flex" role="search">
            <input class="form-control form-control-lg me-2" type="search" placeholder="O que você quer plantar hoje? (ex: Tomate)">
           <a href="/pages/GuiaPlantioPage/GuiaPlantioPage.php" <button   class="btn btn-success btn-lg"><i class="search"></i></button>></a>
             
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- GUIAS DE PLANTIO -->
  <div class="album py-5 bg-body-tertiary"><!-- removida mt-5 -->
  <div class="container">
    <h2 class="text-center mb-5 fw-bold text-success">Criadores de Plantio Populares</h2>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">

      <div class="col">
        <div class="card h-100 card-hover-effect"><!-- removido shadow-sm -->
          <img src="<?= htmlspecialchars('/images/Famosos/CarolCosta.webp', ENT_QUOTES) ?>" class="card-img-top" alt="Carol Costa">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Carol Costa</h5>
            <p class="card-text">Carol Costa é jardineira, autora de 11 livros, criadora da maior escola online de jardinagem e paisagismo do Brasil, pela qual já passaram mais de 50 mil alunos.</p>
            <a href="https://www.youtube.com/minhasplantas" class="btn btn-sm btn-outline-success mt-auto" target="_blank">
              Ver Conteúdo
            </a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 card-hover-effect"><!-- removido shadow-sm -->
          <img src="<?= htmlspecialchars('/images/Famosos/MuriloSoares.jpg', ENT_QUOTES) ?>" class="card-img-top" alt="Murilo Soares">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Murilo Soares</h5>
            <p class="card-text">Engenheiro florestal especialista em plantas ornamentais, ele compartilha dicas valiosas sobre cultivo de hortas orgânicas, manutenção de jardins e cuidados com plantas em geral, em suas redes sociais e cursos online.</p>
            <a href="https://www.youtube.com/@SpagnholPlantas1" class="btn btn-sm btn-outline-success mt-auto" target="_blank">
              Ver Conteúdo
            </a>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 card-hover-effect"><!-- removido shadow-sm -->
          <img src="<?= htmlspecialchars('/images/Famosos/SilviaJeha.jpg', ENT_QUOTES) ?>" class="card-img-top" alt="Silvia Jeha">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Silvia Jeha</h5>
            <p class="card-text">Herborista e paisagista, Silvia frequentemente ensina, em vídeos e aparições na mídia (como no programa "É de Casa"), como montar hortas em casa, usar temperos e cuidar de ervas medicinais, focando em soluções práticas para quem tem pouco espaço.</p>
            <a href="https://www.youtube.com/@sabordefazenda1352" class="btn btn-sm btn-outline-success mt-auto" target="_blank">
              Ver Conteúdo
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
  </div>

<footer class="rodape" class="py-3 bg-dark" style="margin-top: 3rem;">
  <div class="container text-center">
    <p class="rodape" class="mb-0 text-white-50">&copy; 2025 NossaHorta. Todos os direitos reservados.</p>
  </div>
</footer>

  <script src="<?= htmlspecialchars('/js/script.js', ENT_QUOTES) ?>"></script>
  </body>
</html>