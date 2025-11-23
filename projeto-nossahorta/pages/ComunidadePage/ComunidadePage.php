<?php
    require_once __DIR__ . '/../../config/database.php'; // Ajuste o caminho se necessário!
// Lógica da navbar
$iconSrc = '../../images/plant.png';
// Simulação de usuário logado
$usuario_logado = [
    'nome' => 'Jardineiro Feliz',
    'avatar_url' => 'caminho/para/avatar_usuario.jpg'
];

// Simulação de Tópicos
$topicos = [
    [
        'id' => 1,
        'titulo' => 'Melhor adubo orgânico para tomates cereja?',
        'categoria' => 'Hortaliças',
        'autor' => 'Flora_Verde',
        'respostas' => 12,
        'visualizacoes' => 540,
        'ultima_resposta' => '2 horas atrás',
        'trecho' => 'Estou começando a cultivar e gostaria de sugestões...'
    ],
    [
        'id' => 2,
        'titulo' => 'Minha samambaia está secando! O que pode ser?',
        'categoria' => 'Dúvidas Iniciantes',
        'autor' => 'NovatoNoJardim',
        'respostas' => 5,
        'visualizacoes' => 210,
        'ultima_resposta' => '1 dia atrás',
        'trecho' => 'Ela estava tão bonita, mas as pontas estão marrons...'
    ],
    [
        'id' => 3,
        'titulo' => 'Compartilhe sua colheita de abóboras desta estação!',
        'categoria' => 'Compartilhe Colheita',
        'autor' => 'MestreDoPlantio',
        'respostas' => 28,
        'visualizacoes' => 980,
        'ultima_resposta' => 'Ontem',
        'trecho' => 'Estou muito orgulhoso das minhas abóboras este ano...'
    ],

    // Adicione mais tópicos aqui...
];

// Simulação de Membros Ativos
$membros_ativos = [
    ['nome' => 'MestreDoPlantio', 'rank' => 'Guardião', 'avatar' => '../../images/Famosos/Casemiro.jpg'],
    ['nome' => 'Flora_Verde', 'rank' => 'Cultivador', 'avatar' => '../../images/Famosos/Cocielo.jpg'],
];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title> Comunidade </title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=TASA+Explorer:wght@400..800&display=swap" rel="stylesheet">
     <link rel="icon" href="<?= htmlspecialchars($iconSrc) ?>" type="image/png">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/Comunidadepage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">   
    <link rel="icon" href="images/plant.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   
</head>
<body>
        <?php
    require_once dirname(__DIR__, 2) . '/components/Nav/Nav.php';
    ?>
    

    <div class="comunidade-main">
        <aside class="sidebar">
            <h3>🔍 Filtrar Tópicos</h3>
            <input type="text" placeholder="Buscar por palavra-chave..." style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #DDD; border-radius: 5px;">

            <h3>Categorias</h3>
            <ul>
                <li><a href="?cat=hortalicas">Hortaliças <span class="badge">(<?php echo count(array_filter($topicos, fn($t) => $t['categoria'] == 'Hortaliças')) + 5; ?>)</span></a></li>
                <li><a href="?cat=iniciantes">Dúvidas Iniciantes <span class="badge">(<?php echo count(array_filter($topicos, fn($t) => $t['categoria'] == 'Dúvidas Iniciantes')) + 10; ?>)</span></a></li>
                <li><a href="?cat=urbana">Jardinagem Urbana <span class="badge">(18)</span></a></li>
                <li><a href="?cat=pragas">Pragas e Doenças <span class="badge">(25)</span></a></li>
                <li><a href="?cat=colheita">Compartilhe Sua Colheita! <span class="badge">(8)</span></a></li>
            </ul>

            <hr style="margin: 20px 0; border-top: 1px solid #EEE;">

            <h3>🌱 Membros Ativos</h3>
            <?php foreach ($membros_ativos as $membro): ?>
                <div class="member-card">
                    <img src="<?php echo htmlspecialchars($membro['avatar']); ?>" alt="Avatar de <?php echo htmlspecialchars($membro['nome']); ?>">
                    <div>
                        <a href="perfil.php?user=<?php echo urlencode($membro['nome']); ?>"><span><?php echo htmlspecialchars($membro['nome']); ?></span></a>
                        <small style="display: block; color: #777;"><?php echo htmlspecialchars($membro['rank']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </aside>

        <main class="main-content">
            <div class="forum-header">
                <h2 id="h2">Comunidade Plantio</h2>
                <div class="ordem-filtro">
                    <select style="padding: 8px; border-radius: 5px;">
                        <option value="recente">Mais Recentes</option>
                        <option value="popular">Mais Populares</option>
                        <option value="nao-respondido">Sem Resposta</option>
                    </select>
                </div>
            </div>

            <?php foreach ($topicos as $topico): ?>
                <div class="topico-item" data-id="<?php echo $topico['id']; ?>">
                    <span class="tag-categoria"><?php echo htmlspecialchars($topico['categoria']); ?></span>
                    <h3><a href="topico.php?id=<?php echo $topico['id']; ?>"><?php echo htmlspecialchars($topico['titulo']); ?></a></h3>
                    
                    <p class="topico-trecho" style="color: #555; margin: 10px 0;"><?php echo htmlspecialchars($topico['trecho']); ?></p>

                    <div class="topico-info">
                        <small style="color: #777;">
                            Postado por **<?php echo htmlspecialchars($topico['autor']); ?>** | Última resposta: <?php echo htmlspecialchars($topico['ultima_resposta']); ?>
                        </small>
                        
                        <div class="interacoes">
                            <span style="margin-right: 10px;"><i class="fas fa-comment"></i> <?php echo $topico['respostas']; ?></span>
                            <span style="margin-right: 15px;"><i class="fas fa-eye"></i> <?php echo $topico['visualizacoes']; ?></span>
                            
                            <button class="btn-reacao" data-tipo="gostei" data-post-id="<?php echo $topico['id']; ?>" title="Gostei"><i class="far fa-heart"></i></button>
                            <button class="btn-reacao" data-tipo="util" data-post-id="<?php echo $topico['id']; ?>" title="Útil"><i class="fas fa-leaf"></i></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="pagination" style="text-align: center; margin-top: 30px;">
                <a href="#" style="margin: 0 5px;">&laquo; Anterior</a>
                <a href="#" style="margin: 0 5px; font-weight: bold; color: var(--cor-primaria);">1</a>
                <a href="#" style="margin: 0 5px;">2</a>
                <a href="#" style="margin: 0 5px;">3</a>
                <a href="#" style="margin: 0 5px;">Próxima &raquo;</a>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Lógica de Reações (AJAX) - Simulação de interatividade
            $('.btn-reacao').on('click', function(e) {
                e.preventDefault(); // Impede o comportamento padrão do botão
                
                var $button = $(this);
                var postId = $button.data('post-id');
                var reactionType = $button.data('tipo');

                // Simulação de chamada AJAX em JavaScript puro:
                // Em um ambiente real, você enviaria esta requisição para um endpoint PHP
                /*
                $.ajax({
                    url: 'api/registrar_reacao.php',
                    method: 'POST',
                    data: { 
                        post_id: postId,
                        tipo: reactionType 
                    },
                    success: function(response) {
                        // Lógica para atualizar a contagem visualmente
                        alert('Reação registrada com sucesso para o post ' + postId + '!');
                        $button.css('color', 'red'); // Exemplo de destaque visual
                    },
                    error: function() {
                        alert('Erro ao registrar a reação.');
                    }
                });
                */
               
               // Simulação visual instantânea
               alert('Ação simulada: Reação "' + reactionType.toUpperCase() + '" registrada para o Tópico ' + postId + '.');
               $button.css('color', 'var(--cor-destaque)');
            });

            // Lógica para o campo de busca (pode usar AJAX para busca em tempo real)
            $('input[type="text"][placeholder="Buscar por palavra-chave..."]').on('keyup', function() {
                var termo = $(this).val().toLowerCase();
                // Aqui você faria uma chamada AJAX para o PHP que retorna os resultados
                
                // Exemplo de filtro visual (menos eficiente, mas mostra a interatividade)
                $('.topico-item').each(function() {
                    var titulo = $(this).find('h3 a').text().toLowerCase();
                    if (titulo.indexOf(termo) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
</body>
</html>
