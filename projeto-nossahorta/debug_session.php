<?php
// Script de debug para testar sessão após login
require_once __DIR__ . '/session_init.php';

echo "<!DOCTYPE html><html><head><title>Debug Sessão</title></head><body>";
echo "<h1>Debug de Sessão - NossaHorta</h1>";
echo "<pre>";
echo "Session ID depois de start: " . session_id() . "\n\n";
echo "Session Status: " . session_status() . " (1=disabled, 2=active)\n\n";
echo "session_save_path: " . session_save_path() . "\n\n";
echo "Conteúdo de \$_SESSION:\n";
print_r($_SESSION);
echo "\n\nCookies recebidos:\n";
print_r($_COOKIE);
echo "\n\nini_get session.cookie_path: " . ini_get('session.cookie_path') . "\n";
echo "ini_get session.cookie_domain: " . ini_get('session.cookie_domain') . "\n";
echo "</pre>";

echo '<p><a href="/ProjetoNossaHorta10/index.php">Ir para Home</a></p>';
echo '<p><a href="/ProjetoNossaHorta10/pages/LoginPage/LoginPage.php">Ir para Login</a></p>';
echo "</body></html>";
?>