<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (!$nombre || !$email || !$mensaje) {
        flash_set('Complete los campos obligatorios.');
        header('Location: contact.php');
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO contactos (nombre,email,asunto,mensaje) VALUES (?,?,?,?)');
    $stmt->execute([$nombre, $email, $asunto, $mensaje]);

    flash_set('Gracias. Tu mensaje fue enviado.');
    header('Location: contact.php');
    exit;
}

include 'header.php';
$f = flash_get(); 
if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>

<h2>Contacto</h2>

<form method="post" class="form">
    <label>Nombre
        <input name="nombre" required>
    </label>
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Asunto
        <input name="asunto">
    </label>
    <label>Mensaje
        <textarea name="mensaje" required></textarea>
    </label>
    <button type="submit">Enviar</button>
</form>

<!-- 🗺️ Mapa de ubicación -->
<h3>Ubicación de la empresa Padel</h3>
<p>Nos encontramos en: <strong>Avenida Chichas 742, casi Héroes del Chaco - Tupiza</strong></p>

<div style="width:100%; max-width:800px; height:400px; margin-top:10px;">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d964.7627066158084!2d-65.72134102473973!3d-21.4431921139061!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94072923ab762ca5%3A0xf5b9176a553203d!2sTupiza!5e1!3m2!1ses-419!2sbo!4v1760237155569!5m2!1ses-419!2sbo" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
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

    <p style="margin-top:10px;">
        <a href="https://www.google.com/maps/place/Tupiza/" target="_blank" class="btn" 
           style="background-color:#007bff; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none;">
            📍 Ver en Google Maps
        </a>
    </p>
</div>

<?php include 'footer.php'; ?>
