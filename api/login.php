<?php
require_once '_auth.php';
require_once '../db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Método no permitido.');
csrf();
$in = cuerpo();
$s = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
$s->execute([strtolower(trim($in['email'] ?? ''))]);
$u = $s->fetch();
if (!$u || !password_verify((string)($in['password'] ?? ''), $u['password_hash'])) {
    usleep(500000); // frena la fuerza bruta
    fail(401, 'Correo o contraseña incorrectos.');
}
session_regenerate_id(true);
$_SESSION['uid'] = (int)$u['id'];
echo json_encode(['id' => (int)$u['id'], 'nombre' => $u['nombre'], 'email' => $u['email']]);
