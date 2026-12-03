<?php
header('Content-Type: application/json');
session_set_cookie_params(['lifetime' => 1209600, 'path' => '/', 'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https']);
session_start();

function fail($c, $m) { http_response_code($c); echo json_encode(['error' => $m]); exit; }
function cuerpo() { return json_decode(file_get_contents('php://input'), true) ?: []; }
// Defensa CSRF: toda petición que cambia datos debe traer esta cabecera (el frontend la envía)
function csrf() {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'neovault')
        fail(403, 'Solicitud no permitida.');
}
function uid() {
    csrf();
    if (empty($_SESSION['uid'])) fail(401, 'Inicia sesión para continuar.');
    return (int)$_SESSION['uid'];
}
