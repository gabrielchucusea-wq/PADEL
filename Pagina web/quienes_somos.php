<?php include __DIR__ . '/header.php'; ?>
<section class="about">
  <div class="about-container">
    <h1>Quiénes Somos</h1>

    <div class="about-hero">
      <img src="assets/images/empresa_quienes_somos.webp" alt="Nuestro equipo" class="about-image">
      <div class="about-text">
        <p><strong>PADEL</strong> una empresa Industrial donde nos dedicamos a la venta de ropa industrial y equipos de protección para distintos sectores como construcción, minería y manufactura.
        Ofrecemos prendas resistentes, cómodas y seguras, fabricadas con materiales de alta calidad y certificaciones internacionales.
        Desde 2020, trabajamos con marcas reconocidas para garantizar a nuestros clientes con confianza, durabilidad y protección en su trabajo diario.</p>
        <p>Desde nuestros inicios en <strong>2020</strong>, hemos crecido gracias a la confianza de nuestros clientes que valoran nuestra atención personalizada 
        y la calidad de nuestros productos.</p>
      </div>
    </div>

    <h2>Misión</h2>
    <p>En Industrial PADEL tenemos la misión de proteger y equipar a los trabajadores de los sectores industrial, minero y de la construcción, brindando ropa y equipos de seguridad de alta calidad que garanticen comodidad, resistencia y confianza en cada jornada laboral.
       Trabajamos con compromiso, innovación y servicio personalizado para ser el aliado estratégico de las empresas que priorizan la seguridad y el bienestar de su personal.</p>

    <h2>Visión</h2>
    <p>Ser una empresa líder en la distribución de ropa y equipos de protección industrial a nivel nacional, reconocida por su calidad, innovación y compromiso con la seguridad laboral, contribuyendo al desarrollo de entornos de trabajo más seguros y eficientes en todos los sectores productivos.</p>

    <h2>Nuestros Valores</h2>
    <ul class="values-list">
      <li>🤝 <strong>Compromiso:</strong> Nos esforzamos cada día por satisfacer las necesidades de nuestros clientes.</li>
      <li>🚀 <strong>Innovación:</strong> Mejoramos constantemente nuestros procesos y servicios.</li>
      <li>💡 <strong>Transparencia:</strong> Actuamos con honestidad y claridad en todas nuestras operaciones.</li>
      <li>👨‍👩‍👧‍👦 <strong>Trabajo en equipo:</strong> Nuestro personal es el corazón de la empresa.</li>
    </ul>

    <div class="about-team">
      <h2>Nuestro Equipo</h2>
      <div class="team-grid">
        <div class="team-card">
          <img src="assets/images/fundadora.avif" alt="Fundador">
          <h3>Laura Fernández Guzman</h3>
          <p>Fundadora & CEO</p>
           <p>59167637738</p>
        </div>
        <div class="team-card">
          <img src="assets/images/vendedor.webp" alt="Director de Ventas">
          <h3>Carlos Gutiérrez Lara</h3>
          <p>Director de Ventas</p>
           <p>59167637738</p>
        </div>
        <div class="team-card">
          <img src="assets/images/vendedora.avif" alt="Atención al Cliente">
          <h3>María López Merino</h3>
          <p>Atención al Cliente</p>
          <p>59167637738</p>
        </a>
        </div>
      </div>
    </div>

    <div class="about-contact">
      <h2>Contáctanos</h2>
      <p>📍 Dirección: Av. Chichas #123, Tupiza, Potosi - Bolivia</p>
      <p>📞 Teléfono: +591 777 12345</p>
      <p>✉️ Correo: ventas@padel.com</p>
      <p>🕓 Horario: Lunes a Viernes de 8:00 a 18:00</p>
      <p>Sabados de 8:00 a 13:00</p>
    </div>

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

    <div class="about-footer">
      <p>TODOS LOS DERECHOS RESERVADOS<h4>PADEL</h4></p>
      <p>&copy; <?=date('Y')?> </p>
    </div>
  </div>
</section>

<style>
.about-container { max-width: 1000px; margin: 0 auto; padding: 2rem; color: #333; line-height: 1.6; }
.about-hero { display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; margin-bottom: 2rem; }
.about-image { width: 400px; border-radius: 12px; box-shadow: 0 3px 8px rgba(0,0,0,0.2); }
.about-text { flex: 1; }
.values-list { list-style: none; padding: 0; margin: 1rem 0; }
.values-list li { background: #f9f9f9; margin-bottom: 0.8rem; padding: 0.6rem 1rem; border-left: 5px solid #ff6600; border-radius: 6px; }
.team-grid { display: flex; flex-wrap: wrap; justify-content: space-around; gap: 1rem; margin: 1.5rem 0; }
.team-card { width: 280px; text-align: center; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 1rem; }
.team-card img { width: 100%; border-radius: 10px; height: 200px; object-fit: cover; }
.about-contact { background: #f4f4f4; padding: 1.5rem; border-radius: 8px; margin-top: 2rem; }
.about-footer { text-align: center; margin-top: 2rem; color: #777; }
</style>


