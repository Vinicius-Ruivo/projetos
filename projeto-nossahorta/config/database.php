<?php
// Configurações do banco de dados

// --- Configuração Local ---
$host = "sql203.infinityfree.com"; // ou "localhost"
$username = "if0_40322280"; // Usuário padrão do XAMPP/WAMP
$password = "x4uLIBqaF5QFx9y"; // Senha padrão do XAMPP/WAMP é vazia
$database = "if0_40322280_usuarios"; // Nome do banco de dados local

/*
// --- Configurações do Servidor de Produção (InfinityFree) ---
// $host = "sql203.infinityfree.com";
// $username = "if0_40322280"; // Substitua pelo usuário do seu servidor
// $password = "x4uLIBqaF5QFx9y"; // Substitua pela senha do seu servidor
// $database = "if0_40322280_usuários"; // Substitua pelo nome do seu banco
*/

// Criar conexão
$conn = new mysqli($host, $username, $password);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Cria o banco de dados se ele não existir
$conn->query("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// Seleciona o banco de dados
$conn->select_db($database);

// Cria a tabela 'usuarios' se ela não existir
$create_table_query = "
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if (!$conn->query($create_table_query)) {
    die("Erro ao criar a tabela 'usuarios': " . $conn->error);
}

$create_topicos_table = "
CREATE TABLE IF NOT EXISTS `topicos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `autor_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `caminho_foto` varchar(255) DEFAULT NULL,
  `data_postagem` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `autor_id` (`autor_id`),
  FOREIGN KEY (`autor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if (!$conn->query($create_topicos_table)) {
    die("Erro ao criar a tabela 'topicos': " . $conn->error);
}
?>