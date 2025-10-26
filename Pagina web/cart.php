<?php
require_once __DIR__ . '/functions.php';
if (!is_logged_in()) { flash_set('Debes iniciar sesión para ver el carrito.'); header('Location: login.php'); exit; }
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach($_POST['qty'] as $detail_id => $q) {
            $q = max(1, intval($q));
            $stmt = $pdo->prepare('UPDATE pedido_detalle SET cantidad = ? WHERE id = ?');
            $stmt->execute([$q, $detail_id]);
        }
        $cart = get_cart_items($user['id']);
        if ($cart['pedido_id']) update_cart_total($cart['pedido_id']);
        flash_set('Carrito actualizado.');
        header('Location: cart.php'); exit;
    } elseif (isset($_POST['remove'])) {
        $id = intval($_POST['remove']);
        $stmt = $pdo->prepare('DELETE FROM pedido_detalle WHERE id = ?');
        $stmt->execute([$id]);
        $cart = get_cart_items($user['id']);
        if ($cart['pedido_id']) update_cart_total($cart['pedido_id']);
        flash_set('Item eliminado.');
        header('Location: cart.php'); exit;
    } elseif (isset($_POST['empty'])) {
        $cart = get_cart_items($user['id']);
        if ($cart['pedido_id']) {
            $stmt = $pdo->prepare('DELETE FROM pedido_detalle WHERE pedido_id = ?');
            $stmt->execute([$cart['pedido_id']]);
            update_cart_total($cart['pedido_id']);
        }
        flash_set('Carrito vaciado.');
        header('Location: cart.php'); exit;
    }
}
include 'header.php';
$cart = get_cart_items($user['id']);
$items = $cart['items'];
$total = 0;
foreach($items as $it) $total += $it['cantidad'] * $it['precio_unitario'];
$f = flash_get(); if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>
<h2>Tu carrito</h2>
<?php if (empty($items)): ?>
    <p>Tu carrito está vacío. <a href="products.php">Ir al catálogo</a></p>
<?php else: ?>
    <form method="post">
        <table class="cart-table">
            <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acción</th></tr></thead>
            <tbody>
            <?php foreach($items as $it): ?>
                <tr>
                    <td><?=htmlspecialchars($it['nombre'])?></td>
                    <td>Bs.<?=number_format($it['precio_unitario'],2)?></td>
                    <td><input type="number" name="qty[<?=$it['id']?>]" value="<?=$it['cantidad']?>" min="1" style="width:80px"></td>
                    <td>Bs.<?=number_format($it['cantidad'] * $it['precio_unitario'],2)?></td>
                    <td>
                        <button name="remove" value="<?=$it['id']?>" type="submit">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p><strong>Total: Bs.<?=number_format($total,2)?></strong></p>
        <p>
            <button type="submit" name="update">Actualizar carrito</button>
            <button type="submit" name="empty">Vaciar carrito</button>
            <a class="btn" href="checkout.php">Proceder al pago</a>
        </p>
    </form>
<?php endif; ?>
<?php include 'footer.php'; ?>