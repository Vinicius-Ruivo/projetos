<?php
// session_init.php - Inicialização padronizada de sessão para todo o projeto
// Garante que todas as páginas usem exatamente as mesmas configurações

// Só configura se a sessão ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    // Configurações críticas para garantir que o cookie funcione em todo o site
    ini_set('session.cookie_path', '/');
    ini_set('session.cookie_domain', '');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    
    // Inicia a sessão
    session_start();
}
?>