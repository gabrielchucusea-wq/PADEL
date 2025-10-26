<?php require_once __DIR__ . '/functions.php'; $user = current_user(); $cart_ct = $user ? cart_count($user['id']) : 0; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PADEL</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1 class="logo"><a href="index.php">PADEL</a></h1>
    <nav class="main-nav">
      <a href="index.php">Inicio</a>
      <a href="products.php">Productos</a>
      <a href="quienes_somos.php">Quiénes Somos</a>
      <a href="contact.php">Contacto</a>
      <a href="cart.php">Carrito (<?= $cart_ct ?>)</a>
      <?php if ($user): ?>
        <span class="nav-welcome">Hola, <?=htmlspecialchars($user['nombre'])?></span>
        <a href="logout.php">Salir</a>
        <?php if ($user['rol'] === 'admin'): ?>
            <a href="admin_products.php">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="login.php">Ingresar</a>
        <a href="register.php">Registrarse</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
