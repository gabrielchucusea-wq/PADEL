<?php
require_once __DIR__ . '/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, password FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        flash_set('Bienvenido.');
        header('Location: index.php'); exit;
    } else {
        flash_set('Credenciales incorrectas.');
        header('Location: login.php'); exit;
    }
}
include 'header.php';
$f = flash_get(); if ($f) echo '<div class="flash">'.htmlspecialchars($f).'</div>';
?>
<h2>Ingresar</h2>
<form method="post" class="form">
    <label>Email<input type="email" name="email" required></label>
    <label>Contraseña<input type="password" name="password" required></label>
    <button type="submit">Ingresar</button>
</form>
<?php include 'footer.php'; ?>