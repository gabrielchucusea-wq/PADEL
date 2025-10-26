<?php
require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    flash_set('Debes iniciar sesión para pagar.');
    header('Location: login.php');
    exit;
}

$user = current_user();
$cart = get_cart_items($user['id']);

if (!$cart['pedido_id'] || empty($cart['items'])) {
    flash_set('Tu carrito está vacío.');
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?')->execute(['pagado', $cart['pedido_id']]);
    flash_set('Pago registrado. Descarga tu comprobante.');
    header('Location: invoice.php?id=' . $cart['pedido_id']);
    exit;
}

include 'header.php';

$total = 0;
foreach ($cart['items'] as $it) {
    $total += $it['cantidad'] * $it['precio_unitario'];
}

/* 🧾 Generar mensaje de WhatsApp */
$mensaje = "🛒 *Nuevo pedido #%s* de %s\n\n";
$mensaje = sprintf($mensaje, $cart['pedido_id'], $user['nombre']);

foreach ($cart['items'] as $it) {
    $mensaje .= "• " . $it['nombre'] . " x " . $it['cantidad'] . " — Bs " . number_format($it['precio_unitario'], 2) . "\n";
}
$mensaje .= "\n💰 *Total:* Bs " . number_format($total, 2);
$mensaje .= "\n\n📦 Estado: Pendiente de pago";
$mensaje .= "\n👤 Cliente: " . $user['nombre'];

$numero_whatsapp = "59171561085"; // 🔹 Reemplaza con tu número de WhatsApp (ej: 5917xxxxxxx para Bolivia)
$url_mensaje = "https://api.whatsapp.com/send?phone=" . $numero_whatsapp . "&text=" . urlencode($mensaje);
?>

<style>
.checkout-container {
  max-width: 600px;
  margin: 30px auto;
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.checkout-container h2, .checkout-container h3 {
  text-align: center;
}

.checkout-container ul {
  list-style: none;
  padding: 0;
}

.checkout-container li {
  margin-bottom: 8px;
}

.btn {
  display: inline-block;
  margin-top: 15px;
  padding: 10px 18px;
  background-color: #007bff;
  color: white;
  border-radius: 6px;
  text-decoration: none;
}

.btn:hover {
  background-color: #0056b3;
}

/* 🟢 Botón de WhatsApp */
.btn-whatsapp {
  display: inline-block;
  margin-top: 10px;
  padding: 10px 18px;
  background-color: #25D366;
  color: white;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.2s ease;
}

.btn-whatsapp:hover {
  background-color: #1ebe5d;
}
</style>

<div class="checkout-container">
  <h2>Verificar Pedido</h2>
  <h3>Resumen de tu pedido</h3>

  <ul>
  <?php foreach($cart['items'] as $it): ?>
      <li><?=htmlspecialchars($it['nombre'])?> x <?=$it['cantidad']?> — Bs.<?=number_format($it['cantidad']*$it['precio_unitario'],2)?></li>
  <?php endforeach; ?>
  </ul>

  <p><strong>Total a pagar: Bs.<?=number_format($total,2)?></strong></p>

  <!--<form method="post">
      <p>(Este ejemplo marca el pedido como 'pagado' sin procesar un pago real.)</p>
      <button type="submit" class="btn">Confirmar pago y generar comprobante</button>
  </form>-->

  <!-- 🟢 Botón para enviar reporte por WhatsApp -->
  <a href="<?=$url_mensaje?>" target="_blank" class="btn-whatsapp">📱 Enviar reporte por WhatsApp</a>
</div>

<?php include 'footer.php'; ?>
