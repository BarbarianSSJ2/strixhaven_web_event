<?php
// conexion.php
// Ahora este archivo es un puente ciego. No contiene contraseñas.

// 1. Leemos el archivo seguro config.ini
$config = parse_ini_file(__DIR__ . '/config.ini');

if ($config === false) {
    // Si borras el config.ini por accidente, la página se detiene aquí sin revelar nada.
    die("Error crítico: Sistema sellado por el oráculo.");
}

$host = $config['host'];
$db   = $config['db'];
$user = $config['user'];
$pass = $config['pass'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8mb4'");
} catch (PDOException $e) {
    // SEGURIDAD: Nunca mostramos $e->getMessage() en vivo, ya que podría imprimir la ruta de tu servidor o la IP.
    // Solo mostramos un mensaje genérico.
    die("El Gran Archivo no responde. Por favor, avisa a un administrador.");
}
?>