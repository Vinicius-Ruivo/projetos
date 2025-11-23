<?php ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../images/plant.png" type="image/png">
    <title>Encontrar Especialistas</title>
</head>
<body>
        <?php $iconSrc = '../../images/plant.png'; require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php'; ?>
    <div class="container py-5">
        <h1 class="text-white text-success fw-bold text-center mb-5">Encontre um Especialista</h1>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <!-- Card Especialista 1 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-success">
                    <img src="../../images/koppert.jpg" class="card-img-top" alt="Especialista 1">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-success">Koppert do Brasil</h5>
                        <p class="card-text mb-1">Jardineiro e paisagista com 10 anos de experiência em hortas urbanas.</p>
                        <span class="badge bg-success mb-2">Região: Piracicaba/SP</span>
                        <span class="badge bg-light text-success mb-3">Telefone: (19) 3124-3677</span>
                        <a href="https://www.koppert.com.br/" class="btn btn-outline-success mt-auto">Solicitar Contato</a>
                    </div>
                </div>
            </div>
            <!-- Card Especialista 2 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-success">
                    <img src="../../images/spgov2.webp" class="card-img-top" alt="Especialista 2">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-success">Instituto Agronômico(IAC)</h5>
                        <p class="card-text mb-1">Pesquisa agropecuária, incluindo horticultura.</p>
                        <span class="badge bg-success mb-2">Região: Campinas (SP) Brasil</span>
                        <span class="badge bg-light text-success mb-3">Telefone: (19) 2137-0600</span>
                        <a href="https://www.iac.sp.gov.br/" class="btn btn-outline-success mt-auto">Solicitar Contato</a>
                    </div>
                </div>
            </div>
            <!-- Card Especialista 3 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-success">
                    <img src="../../images/embrapa.png" class="card-img-top" alt="Especialista 3">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-success">Embrapa</h5>
                        <p class="card-text mb-1">Pesquisa, Desenvolvimento e Inovação em Hortaliças. Oferece cursos</p>
                        <span class="badge bg-success mb-2">Região: Samambaia Sul/DF</span>
                        <span class="badge bg-light text-success mb-3">Telefone: (61) 3385-9000</span>
                        <a href="https://www.embrapa.br/hortalicas" class="btn btn-outline-success mt-auto">Solicitar Contato</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>