<?php
require_once '_auth.php';
require_once '../db.php';
$uid = uid();

function leer() {
    $in = cuerpo();
    $n = trim($in['nombre'] ?? ''); $i = $in['icono'] ?? 'fa-cube'; $c = $in['color'] ?? '#22d3ee';
    if ($n === '' || mb_strlen($n) > 80) fail(422, 'El nombre es obligatorio (máx. 80 caracteres).');
    if (!preg_match('/^fa-[a-z0-9-]{1,30}$/', $i)) $i = 'fa-cube';
    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $c)) $c = '#22d3ee';
    return [$n, $i, $c];
}
$m = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
try {
    if ($m === 'GET') {
        $s = $pdo->prepare('SELECT c.*, (SELECT COUNT(*) FROM coleccionables i WHERE i.categoria = c.nombre AND i.user_id = c.user_id) AS total
                            FROM categorias c WHERE c.user_id = ? ORDER BY c.nombre');
        $s->execute([$uid]);
        echo json_encode($s->fetchAll());
    } elseif ($m === 'POST') {
        [$n, $i, $c] = leer();
        $pdo->prepare('INSERT INTO categorias (user_id, nombre, icono, color) VALUES (?,?,?,?)')->execute([$uid, $n, $i, $c]);
        $s = $pdo->prepare('SELECT * FROM categorias WHERE id = ?'); $s->execute([$pdo->lastInsertId()]);
        echo json_encode($s->fetch());
    } elseif ($m === 'PUT' && $id) {
        [$n, $i, $c] = leer();
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT nombre FROM categorias WHERE id = ? AND user_id = ?'); $s->execute([$id, $uid]);
        $antes = $s->fetchColumn();
        if ($antes === false) { $pdo->rollBack(); fail(404, 'Categoría no encontrada.'); }
        $pdo->prepare('UPDATE categorias SET nombre=?, icono=?, color=? WHERE id=? AND user_id=?')->execute([$n, $i, $c, $id, $uid]);
        if ($antes !== $n)
            $pdo->prepare('UPDATE coleccionables SET categoria=? WHERE categoria=? AND user_id=?')->execute([$n, $antes, $uid]);
        $pdo->commit();
        echo json_encode(['id' => (int)$id, 'nombre' => $n, 'icono' => $i, 'color' => $c]);
    } elseif ($m === 'DELETE' && $id) {
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT nombre FROM categorias WHERE id = ? AND user_id = ?'); $s->execute([$id, $uid]);
        $n = $s->fetchColumn();
        if ($n !== false) {
            $pdo->prepare("UPDATE coleccionables SET categoria='Sin categoría' WHERE categoria=? AND user_id=?")->execute([$n, $uid]);
            $pdo->prepare('DELETE FROM categorias WHERE id=? AND user_id=?')->execute([$id, $uid]);
        }
        $pdo->commit();
        echo json_encode(['success' => true]);
    } else fail(400, 'Solicitud no válida.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fail($e->getCode() === '23000' ? 409 : 500, $e->getCode() === '23000' ? 'Ya existe una categoría con ese nombre.' : 'Error de base de datos.');
}
