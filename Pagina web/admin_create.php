<?php
// Ejecuta UNA VEZ para crear admin por defecto
require_once __DIR__ . '/functions.php';
$email = 'admin@demo.com';
$nombre = 'Administrador';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) { echo 'El admin ya existe.'; exit; }
$pdo->prepare('INSERT INTO usuarios (nombre,email,password,rol) VALUES (?,?,?,?)')->execute([$nombre,$email,$hash,'admin']);
echo 'Admin creado: '.$email.' / contraseña: '.$password.' (borra este archivo luego).';
?>