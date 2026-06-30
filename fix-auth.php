<?php

// Script para cambiar el método de autenticación de MySQL

try {
    // Conectar como root sin contraseña (conexión local)
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307', 'root', '');

    // Cambiar el método de autenticación para todos los hosts
    $pdo->exec("ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';");
    $pdo->exec("ALTER USER 'root'@'%' IDENTIFIED WITH mysql_native_password BY '';");
    $pdo->exec('FLUSH PRIVILEGES;');

    echo "✓ Método de autenticación cambiado exitosamente a mysql_native_password\n";
} catch (PDOException $e) {
    echo '✗ Error: '.$e->getMessage()."\n";
    exit(1);
}
