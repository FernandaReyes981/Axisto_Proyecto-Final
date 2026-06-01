<?php
$password = 'admin123'; // Cambia por la contraseña que quieras
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Contraseña: " . $password . "\n";
echo "Hash: " . $hash;
?>