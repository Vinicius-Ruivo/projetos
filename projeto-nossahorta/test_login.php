<?php
// Teste direto de sessão - simula o que processa_login faz
require_once __DIR__ . '/session_init.php';

$_SESSION['user_id'] = 999;
$_SESSION['user_name'] = 'Teste Usuario';

echo "<!DOCTYPE html><html><head><title>Teste Login</title></head><body>";
echo "<h1>Sessão Criada!</h1>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Cookie Path: " . ini_get('session.cookie_path') . "\n";
echo "\n\$_SESSION definida:\n";
print_r($_SESSION);
echo "</pre>";

echo '<p><strong>Agora clique no link abaixo e veja se o nome aparece na nav:</strong></p>';
echo '<p><a href="/ProjetoNossaHorta10/index.php" style="font-size:20px; color:blue;">IR PARA HOME (deve mostrar "Teste Usuario")</a></p>';
echo '<p><a href="/ProjetoNossaHorta10/debug_session.php">Ver debug de sessão</a></p>';
echo "</body></html>";
?>