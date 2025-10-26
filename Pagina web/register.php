<?php
require_once __DIR__ . '/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$nombre || !$email || !$password) {
        flash_set('Complete todos los campos.');
        header('Location: register.php'); exit;
    }
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        flash_set('El email ya está registrado.');
        header('Location: register.php'); exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nombre,email,password,rol) VALUES (?,?,?,?)');
    $stmt->execute([$nombre,$email,$hash,'cliente']);
    flash_set('Registro exitoso. Ya puedes ingresar.');
    header('Location: login.php'); exit;
}
include 'header.php';
$f = flash_get(); if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>
<h2>Registrarse</h2>
<form method="post" class="form">
    <label>Nombre<input name="nombre" required></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Contraseña<input type="password" name="password" required></label>
    <button type="submit">Crear cuenta</button>
</form>
<?php include 'footer.php'; ?>