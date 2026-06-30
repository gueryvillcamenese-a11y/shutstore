<?php

// Script para crear un nuevo usuario con mysql_native_password

$host = '127.0.0.1';
$port = 3307;
$user = 'root';
$pass = '';

// Intentar con diferentes opciones de PDO
$options = [
    PDO::MYSQL_ATTR_AUTH_PLUGIN => 'mysql_native_password',
];

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, $options);

    // Crear un nuevo usuario
    $pdo->exec("CREATE USER IF NOT EXISTS 'laravel'@'%' IDENTIFIED WITH mysql_native_password BY '';");
    $pdo->exec("GRANT ALL PRIVILEGES ON shutstore.* TO 'laravel'@'%';");
    $pdo->exec('FLUSH PRIVILEGES;');

    echo "✓ Usuario 'laravel' creado exitosamente\n";
} catch (PDOException $e) {
    echo '✗ Error: '.$e->getMessage()."\n";
    exit(1);
}
