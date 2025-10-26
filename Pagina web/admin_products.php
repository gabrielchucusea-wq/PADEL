<?php
require_once __DIR__ . '/functions.php';
if (!is_admin()) { flash_set('No autorizado.'); header('Location: login.php'); exit; }
$stmt = $pdo->query('SELECT p.*, c.nombre as categoria FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.fecha_creacion DESC');
$productos = $stmt->fetchAll();
include 'header.php';
$f = flash_get(); if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>
<h2>Gestión de Productos</h2>
<p><a class="btn" href="product_form.php">Crear producto</a></p>
<table class="cart-table">
    <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($productos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td>$<?= number_format($p['precio'],2) ?></td>
            <td><?= $p['stock'] ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td>
                <a href="product_form.php?id=<?= $p['id'] ?>">Editar</a>
                <form method="post" action="delete_product.php" style="display:inline" onsubmit="return confirm('Eliminar producto?');">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>