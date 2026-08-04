<?php
// conexion.php
// Archivo central de conexión a la base de datos usando PDO

$host = "127.0.0.1";
$puerto = "3306";
$baseDatos = "dblibreria";
$usuario = "root";
$contrasena = ""; // XAMPP por defecto no tiene contraseña para root

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    // Para que PDO lance excepciones si algo falla (más fácil de depurar)
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}