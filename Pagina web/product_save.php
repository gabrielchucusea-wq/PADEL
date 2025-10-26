<?php
require_once __DIR__ . '/functions.php';
if (!is_admin()) { flash_set('No autorizado.'); header('Location: login.php'); exit; }
$id = intval($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$precio = floatval($_POST['precio'] ?? 0);
$stock = intval($_POST['stock'] ?? 0);
$categoria_id = $_POST['categoria_id'] ? intval($_POST['categoria_id']) : null;
$imagenPath = null;
if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
    $up = upload_image($_FILES['imagen']);
    if ($up === null) {
        flash_set('Error en la subida de la imagen (tipo o tamaño).');
        header('Location: product_form.php' . ($id?('?id='.$id):''));
        exit;
    }
    $imagenPath = $up;
}
if ($id > 0) {
    if ($imagenPath) {
        $stmt = $pdo->prepare('UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=?, categoria_id=? WHERE id=?');
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagenPath, $categoria_id, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, categoria_id=? WHERE id=?');
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria_id, $id]);
    }
    flash_set('Producto actualizado.');
} else {
    $stmt = $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria_id) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagenPath, $categoria_id]);
    flash_set('Producto creado.');
}
header('Location: admin_products.php');
exit;
?>