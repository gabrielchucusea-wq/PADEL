<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function current_user() {
    global $pdo;
    if (!is_logged_in()) return null;
    $stmt = $pdo->prepare('SELECT id, nombre, email, rol FROM usuarios WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function is_admin() {
    $u = current_user();
    return $u && ($u['rol'] === 'admin');
}

function flash_set($msg) {
    $_SESSION['flash'] = $msg;
}
function flash_get() {
    if (!empty($_SESSION['flash'])) {
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $m;
    }
    return null;
}

// CART helpers (persistente en DB)
function get_or_create_cart($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM pedidos WHERE usuario_id = ? AND estado = 'pendiente' LIMIT 1");
    $stmt->execute([$user_id]);
    $r = $stmt->fetch();
    if ($r) return $r['id'];
    $stmt = $pdo->prepare('INSERT INTO pedidos (usuario_id, total, estado) VALUES (?,?,?)');
    $stmt->execute([$user_id, 0.00, 'pendiente']);
    return $pdo->lastInsertId();
}

function add_to_cart_db($user_id, $producto_id, $cantidad=1) {
    global $pdo;
    $cart_id = get_or_create_cart($user_id);
    $stmt = $pdo->prepare('SELECT id, cantidad FROM pedido_detalle WHERE pedido_id = ? AND producto_id = ?');
    $stmt->execute([$cart_id, $producto_id]);
    $row = $stmt->fetch();
    if ($row) {
        $newq = $row['cantidad'] + $cantidad;
        $stmt = $pdo->prepare('UPDATE pedido_detalle SET cantidad = ? WHERE id = ?');
        $stmt->execute([$newq, $row['id']]);
    } else {
        $p = $pdo->prepare('SELECT precio FROM productos WHERE id = ?');
        $p->execute([$producto_id]);
        $prod = $p->fetch();
        if (!$prod) return false;
        $stmt = $pdo->prepare('INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?,?,?,?)');
        $stmt->execute([$cart_id, $producto_id, $cantidad, $prod['precio']]);
    }
    update_cart_total($cart_id);
    return true;
}

function update_cart_total($cart_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT SUM(cantidad * precio_unitario) as total FROM pedido_detalle WHERE pedido_id = ?');
    $stmt->execute([$cart_id]);
    $t = $stmt->fetchColumn() ?: 0;
    $stmt = $pdo->prepare('UPDATE pedidos SET total = ? WHERE id = ?');
    $stmt->execute([$t, $cart_id]);
}

function get_cart_items($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT p.id FROM pedidos p WHERE p.usuario_id = ? AND p.estado = "pendiente" LIMIT 1');
    $stmt->execute([$user_id]);
    $r = $stmt->fetch();
    if (!$r) return ['pedido_id' => null, 'items' => []];
    $pedido_id = $r['id'] ?? reset($r);
    $stmt = $pdo->prepare('SELECT d.id, d.producto_id, d.cantidad, d.precio_unitario, pr.nombre, pr.imagen FROM pedido_detalle d JOIN productos pr ON pr.id = d.producto_id WHERE d.pedido_id = ?');
    $stmt->execute([$pedido_id]);
    $items = $stmt->fetchAll();
    return ['pedido_id' => $pedido_id, 'items' => $items];
}

function cart_count($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT SUM(d.cantidad) FROM pedido_detalle d JOIN pedidos p ON p.id = d.pedido_id WHERE p.usuario_id = ? AND p.estado = "pendiente"');
    $stmt->execute([$user_id]);
    return intval($stmt->fetchColumn() ?: 0);
}

// Upload imagen segura
function upload_image($file) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg','image/png','image/gif'];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 4 * 1024 * 1024) return null; // 4MB
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('img_') . '.' . $ext;
    $dir = __DIR__ . '/assets/images/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $dest = $dir . '/' . $name;
    if (move_uploaded_file($file['tmp_name'], $dest)) return 'assets/images/uploads/' . $name;
    return null;
}
?>