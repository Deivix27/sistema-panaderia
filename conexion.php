<?php
$host = "localhost";
$dbname = "panaderia_db";
$username = "root"; // Por defecto en XAMPP es root
$password = "";     // Por defecto en XAMPP está vacío

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar errores para que nos avise si algo falla
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

