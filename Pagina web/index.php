<?php
require_once __DIR__ . '/functions.php';

$stmt = $pdo->query('SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, c.nombre as categoria
                     FROM productos p 
                     LEFT JOIN categorias c ON p.categoria_id = c.id
                     ORDER BY p.fecha_creacion DESC LIMIT 6');
$productos = $stmt->fetchAll();

include 'header.php';

$flash = flash_get();
if ($flash) echo '<div class="flash">'.htmlspecialchars($flash).'</div>';
?>

<style>
/* 🎠 Slider principal */
.slider {
  position: relative;
  width: 100%;
  height: 60vh;
  max-height: 550px;
  overflow: hidden;
}

.slide {
  display: none;
  position: absolute;
  width: 100%;
  height: 100%;
}

.slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(75%);
}

.slide.active {
  display: block;
  animation: fade 1s ease-in-out;
}

@keyframes fade {
  from {opacity: 0;}
  to {opacity: 1;}
}

/* Texto sobre el slider */
.slide-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: white;
}

.slide-text h1 {
  font-size: 2.8em;
  margin-bottom: 10px;
  font-weight: bold;
}

.slide-text p {
  font-size: 1.2em;
}

.slide-text .btn {
  margin-top: 15px;
  background: #007bff;
  color: white;
  padding: 10px 18px;
  border-radius: 6px;
  text-decoration: none;
}

.slide-text .btn:hover {
  background: #0056b3;
}

/* 🔸 Flechas del slider */
.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  padding: 12px;
  background: rgba(0,0,0,0.4);
  color: white;
  font-weight: bold;
  border-radius: 50%;
  user-select: none;
}

.prev:hover, .next:hover {
  background: rgba(0,0,0,0.6);
}

.prev { left: 15px; }
.next { right: 15px; }

/* 🛍️ Productos destacados */
.featured {
  padding: 40px 20px;
  background: #f8f8f8;
  text-align: center;
}

.featured h2 {
  font-size: 1.8em;
  color: #333;
  margin-bottom: 25px;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  max-width: 1200px;
  margin: auto;
}

.product-card {
  background: white;
  border-radius: 10px;
  overflow: hidden;
  border: 1px solid #ddd;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}

.product-card img {
  width: 100%;
  height: 220px;
  object-fit: contain;
  background-color: #f9f9f9;
}

.product-info {
  padding: 15px;
}

.product-info h3 {
  font-size: 1.1em;
  margin-bottom: 5px;
}

.product-info .categoria {
  font-size: 0.9em;
  color: #777;
}

.price {
  color: #007bff;
  font-weight: bold;
  margin: 8px 0;
}

.btn {
  background: #007bff;
  color: white;
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
}

.btn:hover {
  background: #0056b3;
}

/* 📩 Contacto */
.contact-section {
  text-align: center;
  padding: 40px 20px;
  background: #fff;
}

.contact-section h2 {
  font-size: 1.6em;
  color: #333;
}

.btn-secondary {
  background: #28a745;
}

.btn-secondary:hover {
  background: #1e7e34;
}
</style>

<!-- 🎠 Slider principal -->
<div class="slider">
  <div class="slide active">
    <img src="assets/images/slider1.webp" alt="Slide 1">
    <div class="slide-text">
      <h1>Bienvenido a <span class="brand">PADEL</span></h1>
      <p>Los mejores productos para tu juego y estilo</p>
      <a href="products.php" class="btn">Explorar ahora</a>
    </div>
  </div>

  <div class="slide">
    <img src="assets/images/sliders2.jpg" alt="Slide 2">
    <div class="slide-text">
      <h1>Equipamiento Profesional</h1>
      <p>Paletas, indumentaria y más de las mejores marcas</p>
      <a href="products.php" class="btn">Ver catálogo</a>
    </div>
  </div>

  <div class="slide">
    <img src="assets/images/sliders3.jpg" alt="Slide 3">
    <div class="slide-text">
      <h1>Ofertas y promociones</h1>
      <p>No te pierdas los descuentos exclusivos</p>
      <a href="products.php" class="btn">Aprovechar</a>
    </div>
  </div>

  <!-- Flechas -->
  <span class="prev" onclick="changeSlide(-1)">&#10094;</span>
  <span class="next" onclick="changeSlide(1)">&#10095;</span>
</div>

<section class="featured">
  <h2>Productos destacados</h2>
  <div class="product-grid">
    <?php foreach($productos as $prod): ?>
      <div class="product-card">
        <img src="<?= htmlspecialchars($prod['imagen'] ?: 'assets/images/placeholder.png') ?>" alt="">
        <div class="product-info">
          <h3><?=htmlspecialchars($prod['nombre'])?></h3>
          <p class="categoria"><?=htmlspecialchars($prod['categoria'])?></p>
          <p class="price">Bs <?=number_format($prod['precio'],2)?></p>
          <a href="product.php?id=<?= $prod['id'] ?>" class="btn">Ver detalle</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="contact-section">
  <h2>¿Tienes dudas o consultas?</h2>
  <p>Envíanos un mensaje y te ayudaremos con gusto.</p>
  <a href="contact.php" class="btn btn-secondary">Contáctanos</a>
</section>

<script>
// 🎞️ Script simple para el slider automático
let slideIndex = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(n) {
  slides.forEach((slide, i) => {
    slide.classList.remove('active');
    if (i === n) slide.classList.add('active');
  });
}

function changeSlide(n) {
  slideIndex = (slideIndex + n + slides.length) % slides.length;
  showSlide(slideIndex);
}

// Cambio automático cada 5 segundos
setInterval(() => changeSlide(1), 5000);
</script>

<!-- 🔗 Enlaces de contacto y redes sociales -->
<div style="margin-top:20px; text-align:center;">
    <h3>Contáctanos también por:</h3>

    <p>
        <!-- WhatsApp -->
        <a href="https://wa.me/59171561085" target="_blank" style="margin:0 10px; text-decoration:none;">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg" width="30" alt="WhatsApp">
        </a>

        <!-- Facebook -->
        <a href="https://facebook.com/padeltupiza" target="_blank" style="margin:0 10px; text-decoration:none;">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" width="30" alt="Facebook">
        </a>

        <!-- Instagram -->
        <a href="https://instagram.com/padeltupiza" target="_blank" style="margin:0 10px; text-decoration:none;">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" width="30" alt="Instagram">
        </a>

        <!-- TikTok -->
        <a href="https://www.tiktok.com/@padeltupiza" target="_blank" style="margin:0 10px; text-decoration:none;">
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/tiktok.svg" width="30" alt="TikTok">
        </a>
    </p>
</div>
<?php include 'footer.php'; ?>
