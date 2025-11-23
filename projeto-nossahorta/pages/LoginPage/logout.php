<?php
require_once dirname(__DIR__, 2) . '/session_init.php';
session_unset();
session_destroy();
$baseUrl = '/ProjetoNossaHorta10';
header('Location: ' . $baseUrl . '/index.php');
exit();
?>
