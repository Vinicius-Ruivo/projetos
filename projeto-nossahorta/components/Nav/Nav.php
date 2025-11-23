<?php
// ----- Lógica Diretório Base -----
// Script name pega o diretório, detectedBase formata ele, e o if transforma em string vazia
$scriptName = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
$detectedBase = rtrim(dirname($scriptName), '/\\');
// dirname('/') ou dirname('/index.php') pode retornar '/', que vira string vazia após rtrim
if ($detectedBase === '' || $detectedBase === '.') {
  $detectedBase = '';
}

// ---- Variáveis configuráveis (replicadas do 09) ----
// $baseUrl => caminho base web do projeto
// $iconSrc => src da imagem do ícone inicial
$iconSrc = '/images/plant.png';

// Usa inicialização padronizada de sessão (se ainda não foi chamada pela página principal)
require_once dirname(__DIR__, 2) . '/session_init.php';
?><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <nav class="navbar navbar-expand-lg navbar-light fixed-top bg-white shadow-sm">
    <div class="container justify-content-between">
      <div class="d-flex align-items-center">
        <img id="iconinicial" src="<?= htmlspecialchars($iconSrc, ENT_QUOTES) ?>" alt="NossaHorta" class="me-2" style="height:2.0rem;">
        <a class="navbar-brand fw-bold text-success fs-4" href="<?= htmlspecialchars('../../index.php', ENT_QUOTES) ?>">NossaHorta</a>
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav gap-3">
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="<?= htmlspecialchars('../../index.php', ENT_QUOTES) ?>">Home</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="<?= htmlspecialchars('../../pages/GuiaPlantioPage/GuiaPlantioPage.php', ENT_QUOTES) ?>">Guias de Plantio</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="<?= htmlspecialchars('../../pages/ComunidadePage/ComunidadePage.php', ENT_QUOTES) ?>">Comunidade</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="<?= htmlspecialchars('../../pages/EspecialistasPage/EspecialistasPage.php', ENT_QUOTES) ?>">Encontrar Especialistas</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="<?= htmlspecialchars('../../pages/SobreosCriadores/sobre.php', ENT_QUOTES) ?>">Sobre Nós</a></li>
        </ul>
      </div>

      <div class="d-flex align-items-center">
    <?php if (isset($_SESSION['user_name'])): ?>
            <div class="dropdown">
                <button class="btn btn-success fw-semibold px-4 dropdown-toggle" type="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink">
          <li><a class="dropdown-item" href="<?= htmlspecialchars($baseUrl . '/pages/LoginPage/logout.php', ENT_QUOTES) ?>">Sair</a></li>
                </ul>
            </div>
        <?php else: ?>
      <a href="<?= htmlspecialchars($baseUrl . '/pages/CadastroLoginPage/CadastroLoginPage.php', ENT_QUOTES) ?>" class="btn btn-success fw-semibold px-4">
        <i class="bi bi-person-fill-add me-1"></i> Entrar
            </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>