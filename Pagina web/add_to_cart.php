<?php
require_once __DIR__ . '/functions.php';
if (!is_logged_in()) { flash_set('Debes iniciar sesión para agregar productos al carrito.'); header('Location: login.php'); exit; }
$user = current_user();
$producto_id = intval($_POST['producto_id'] ?? 0);
$cantidad = max(1, intval($_POST['cantidad'] ?? 1));
if ($producto_id <= 0) { flash_set('Producto inválido.'); header('Location: products.php'); exit; }
$ok = add_to_cart_db($user['id'], $producto_id, $cantidad);
if ($ok) flash_set('Producto agregado al carrito.');
else flash_set('Error al agregar al carrito.');
header('Location: cart.php');
?>