<?php
require_once 'config.php';

// Solo se acepta POST con token CSRF válido. Cualquier otra petición
// (por ejemplo, escribir la URL en el navegador) se rechaza y la sesión sigue activa.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValido()) {
    header('Location: dashboard.php');
    exit;
}

$_SESSION = [];

// Eliminar la cookie de sesión del navegador
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: index.php');
exit;
