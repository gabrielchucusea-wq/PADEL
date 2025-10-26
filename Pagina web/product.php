<?php
require_once __DIR__ . '/functions.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, c.nombre as categoria FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('HTTP/1.0 404 Not Found'); echo 'Producto no encontrado'; exit; }
include 'header.php';
?>
<div class="product-detail">
  <img src="<?=htmlspecialchars($p['imagen']?:'assets/images/placeholder.png')?>" alt="">
  <div class="info">
    <h2><?=htmlspecialchars($p['nombre'])?></h2>
    <p class="categoria"><?=htmlspecialchars($p['categoria'])?></p>
    <p class="price">Bs <?=number_format($p['precio'],2)?></p>
    <p><?=nl2br(htmlspecialchars($p['descripcion']))?></p>
    <form method="post" action="add_to_cart.php">
      <input type="hidden" name="producto_id" value="<?=$p['id']?>">
      <label>Cantidad <input type="number" name="cantidad" value="1" min="1" style="width:80px"></label>
      <?php if (!is_logged_in()): ?>
        <p><a href="login.php" class="btn">Inicia sesión para comprar</a></p>
      <?php else: ?>
        <button type="submit" class="btn">Agregar al carrito</button>
      <?php endif; ?>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>