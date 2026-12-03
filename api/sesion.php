<?php
require_once '_auth.php';
require_once '../db.php';
$id = uid();
$s = $pdo->prepare('SELECT id, nombre, email FROM usuarios WHERE id = ?');
$s->execute([$id]);
$u = $s->fetch();
if (!$u) { $_SESSION = []; fail(401, 'Sesión no válida.'); }
echo json_encode($u);
