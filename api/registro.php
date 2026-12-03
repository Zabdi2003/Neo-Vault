<?php
require_once '_auth.php';
require_once '../db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Método no permitido.');
csrf();
$in = cuerpo();
$email = strtolower(trim($in['email'] ?? ''));
$pass  = (string)($in['password'] ?? '');
$nombre = trim($in['nombre'] ?? '') ?: explode('@', $email)[0];
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) fail(422, 'Escribe un correo válido.');
if (strlen($pass) < 8) fail(422, 'La contraseña debe tener al menos 8 caracteres.');
$nombre = mb_substr($nombre, 0, 60);

$defaults = [['Cartas TCG','fa-clone','#22d3ee'],['Figuras & Action Figures','fa-robot','#a78bfa'],
    ['Videojuegos Retro','fa-gamepad','#4ade80'],['Sneakers & Moda','fa-shoe-prints','#fb7185'],
    ['Cómics & Mangas','fa-book-open','#fbbf24'],['Monedas & Antigüedades','fa-coins','#f59e0b']];
try {
    $pdo->beginTransaction();
    $primero = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() === 0;
    $pdo->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?,?,?)')
        ->execute([$nombre, $email, password_hash($pass, PASSWORD_DEFAULT)]);
    $id = (int)$pdo->lastInsertId();
    if ($primero) { // hereda los datos que existían antes del login
        $pdo->prepare('UPDATE coleccionables SET user_id=? WHERE user_id IS NULL')->execute([$id]);
        $pdo->prepare('UPDATE categorias SET user_id=? WHERE user_id IS NULL')->execute([$id]);
    }
    $s = $pdo->prepare('SELECT COUNT(*) FROM categorias WHERE user_id=?'); $s->execute([$id]);
    if ((int)$s->fetchColumn() === 0) {
        $ins = $pdo->prepare('INSERT INTO categorias (user_id, nombre, icono, color) VALUES (?,?,?,?)');
        foreach ($defaults as $d) $ins->execute([$id, ...$d]);
    }
    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($e->getCode() === '23000') fail(409, 'Ese correo ya está registrado.');
    fail(500, 'No se pudo crear la cuenta.');
}
session_regenerate_id(true);
$_SESSION['uid'] = $id;
echo json_encode(['id' => $id, 'nombre' => $nombre, 'email' => $email]);
