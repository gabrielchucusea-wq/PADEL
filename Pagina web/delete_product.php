<?php
require_once __DIR__ . '/functions.php';
if (!is_admin()) { flash_set('No autorizado.'); header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: admin_products.php'); exit; }
$id = intval($_POST['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('SELECT imagen FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if ($r && !empty($r['imagen']) && file_exists(__DIR__ . '/' . $r['imagen'])) {
        @unlink(__DIR__ . '/' . $r['imagen']);
    }
    $pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
    flash_set('Producto eliminado.');
}
header('Location: admin_products.php');
exit;
?>