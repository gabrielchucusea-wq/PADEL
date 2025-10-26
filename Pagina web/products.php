<?php
require_once __DIR__ . '/functions.php';

$limit = 9;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$totalQuery = $pdo->query('SELECT COUNT(*) FROM productos');
$totalProductos = $totalQuery->fetchColumn();
$totalPaginas = max(1, ceil($totalProductos / $limit));

$stmt = $pdo->prepare('SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, c.nombre as categoria
                       FROM productos p 
                       LEFT JOIN categorias c ON p.categoria_id = c.id
                       ORDER BY p.fecha_creacion DESC 
                       LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->execute();

$productos = $stmt->fetchAll();

include 'header.php';
?>

<style>
/* 🧩 Contenedor del catálogo */
h2 {
  text-align: center;
  margin-top: 20px;
  color: #333;
  font-size: 1.8em;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  max-width: 1200px;
  margin: 30px auto;
  padding: 10px 20px;
}

/* 🧱 Tarjeta individual del producto */
.product-card {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 12px;
  overflow: hidden;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 14px rgba(0,0,0,0.15);
}

/* 🖼️ Imagen del producto */
.product-card img {
  width: 100%;
  height: 240px;
  object-fit: contain;
  background-color: #f9f9f9;
  border-bottom: 1px solid #eee;
}

/* 📋 Información del producto */
.product-info {
  padding: 15px;
}

.product-info h3 {
  font-size: 1.2em;
  color: #333;
  margin: 10px 0 5px;
  min-height: 48px;
}

.price {
  color: #007bff;
  font-weight: bold;
  font-size: 1.1em;
  margin: 8px 0;
}

/* 🟩 Botones */
.btn {
  display: inline-block;
  margin-top: 8px;
  padding: 8px 14px;
  background-color: #007bff;
  color: white;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.2s ease;
}

.btn:hover {
  background-color: #0056b3;
}

/* 🟢 Botón de WhatsApp */
.btn-whatsapp {
  display: inline-block;
  margin-top: 6px;
  padding: 8px 14px;
  background-color: #25D366;
  color: white;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.2s ease;
}

.btn-whatsapp:hover {
  background-color: #1ebe5d;
}

/* 📄 Paginación */
.pagination {
  text-align: center;
  margin: 30px 0;
}

.pagination a {
  display: inline-block;
  padding: 8px 14px;
  margin: 0 4px;
  border: 1px solid #ddd;
  border-radius: 6px;
  color: #333;
  text-decoration: none;
  transition: background 0.2s ease, color 0.2s ease;
}

.pagination a:hover {
  background: #007bff;
  color: white;
}

.pagination a.active {
  background: #007bff;
  color: white;
  border-color: #007bff;
}

/* 📱 Responsivo */
@media (max-width: 600px) {
  .product-card img {
    height: 200px;
  }
}
</style>

<h2>Catálogo de productos</h2>

<div class="product-grid">
  <?php foreach($productos as $p): 
    $url = urlencode("https://".$_SERVER['HTTP_HOST']."/product.php?id=".$p['id']);
    $mensaje = urlencode("Mira este producto: ".$p['nombre']." - Bs ".number_format($p['precio'],2)." 👉 ".$url);
    $whatsapp = "https://api.whatsapp.com/send?text=$mensaje";
  ?>
    <div class="product-card">
      <img src="<?=htmlspecialchars($p['imagen'] ?: 'assets/images/placeholder.png')?>" alt="<?=htmlspecialchars($p['nombre'])?>">
      <div class="product-info">
        <h3><?=htmlspecialchars($p['nombre'])?></h3>
        <p class="price">Bs <?=number_format($p['precio'], 2)?></p>
        <a href="product.php?id=<?=$p['id']?>" class="btn">Ver</a>
        <a href="<?=$whatsapp?>" target="_blank" class="btn-whatsapp">📱 Compartir</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="pagination">
  <?php if ($page > 1): ?>
    <a href="?page=<?=$page-1?>">&laquo; Anterior</a>
  <?php endif; ?>
  
  <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
    <a class="<?=($i == $page) ? 'active' : ''?>" href="?page=<?=$i?>"><?=$i?></a>
  <?php endfor; ?>
  
  <?php if ($page < $totalPaginas): ?>
    <a href="?page=<?=$page+1?>">Siguiente &raquo;</a>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
