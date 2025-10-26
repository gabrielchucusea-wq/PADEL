<?php
require_once __DIR__ . '/functions.php';
if (!is_admin()) { flash_set('No autorizado.'); header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$producto = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
}
$categorias = $pdo->query('SELECT id,nombre FROM categorias')->fetchAll();
include 'header.php';
$f = flash_get(); if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>
<h2><?= $id ? 'Editar' : 'Crear' ?> producto</h2>
<form method="post" action="product_save.php" enctype="multipart/form-data" class="form">
    <input type="hidden" name="id" value="<?= $producto['id'] ?? 0 ?>">
    <label>Nombre<input name="nombre" value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>" required></label>
    <label>Descripción<textarea name="descripcion"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea></label>
    <label>Precio<input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($producto['precio'] ?? '') ?>" required></label>
    <label>Stock<input type="number" name="stock" value="<?= htmlspecialchars($producto['stock'] ?? 0) ?>" required></label>
    <label>Categoría
        <select name="categoria_id">
            <option value="">-- Ninguna --</option>
            <?php foreach($categorias as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($producto['categoria_id']) && $producto['categoria_id']==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Imagen (JPG/PNG/GIF) <input type="file" name="imagen"></label>
    <?php if (!empty($producto['imagen'])): ?>
        <p>Imagen actual: <img src="<?= htmlspecialchars($producto['imagen']) ?>" style="max-width:120px"></p>
    <?php endif; ?>
    <button type="submit">Guardar</button>
</form>
<?php include 'footer.php'; ?>