<?php
require_once '_auth.php';
require_once '../db.php';
$uid = uid();

function campos() {
    $in = cuerpo();
    foreach (['nombre', 'categoria', 'rareza', 'estado'] as $k)
        if (trim($in[$k] ?? '') === '') fail(422, "Falta el campo: $k");
    $estatus = in_array($in['estatus'] ?? '', ['coleccion', 'wishlist'], true) ? $in['estatus'] : 'coleccion';
    $compra = ($in['precio_compra'] ?? '') === '' ? null : max(0, (float)$in['precio_compra']);
    return [trim($in['nombre']), trim($in['categoria']), $in['rareza'], $in['estado'],
            max(0, (float)($in['precio'] ?? 0)), $compra, $estatus, $in['notas'] ?? '', $in['imagen_url'] ?? ''];
}
function uno($pdo, $id, $uid) {
    $s = $pdo->prepare('SELECT * FROM coleccionables WHERE id = ? AND user_id = ?');
    $s->execute([$id, $uid]);
    return $s->fetch() ?: fail(404, 'Item no encontrado.');
}

$m = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
try {
    if ($m === 'GET') {
        $s = $pdo->prepare('SELECT * FROM coleccionables WHERE user_id = ? ORDER BY creado_en DESC');
        $s->execute([$uid]);
        echo json_encode($s->fetchAll());
    } elseif ($m === 'POST') {
        $pdo->prepare('INSERT INTO coleccionables (nombre, categoria, rareza, estado, precio, precio_compra, estatus, notas, imagen_url, user_id)
                       VALUES (?,?,?,?,?,?,?,?,?,?)')->execute([...campos(), $uid]);
        echo json_encode(uno($pdo, $pdo->lastInsertId(), $uid));
    } elseif ($m === 'PUT' && $id) {
        uno($pdo, $id, $uid);
        $pdo->prepare('UPDATE coleccionables SET nombre=?, categoria=?, rareza=?, estado=?, precio=?, precio_compra=?, estatus=?, notas=?, imagen_url=?
                       WHERE id=? AND user_id=?')->execute([...campos(), $id, $uid]);
        echo json_encode(uno($pdo, $id, $uid));
    } elseif ($m === 'DELETE' && $id) {
        $pdo->prepare('DELETE FROM coleccionables WHERE id = ? AND user_id = ?')->execute([$id, $uid]);
        echo json_encode(['success' => true]);
    } else fail(400, 'Solicitud no válida.');
} catch (PDOException $e) { fail(500, 'Error de base de datos.'); }
