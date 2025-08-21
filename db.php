<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "actividad2";

// Conexión simple
$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    // Solo registrar error, NO usar die() que muestra HTML
    error_log("Conexión fallida: " . $conn->connect_error);
    // No matamos el script, dejamos que $conn tenga el error
}

// Solo crear tablas si la conexión fue exitosa
if (!$conn->connect_error) {
    // Crear tabla users si no existe
    $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if (!$conn->query($sqlUsers)) {
        error_log("Error creating users table: " . $conn->error);
    }

    // Crear tabla items si no existe
    $sqlItems = "CREATE TABLE IF NOT EXISTS items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        created_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if (!$conn->query($sqlItems)) {
        error_log("Error creating items table: " . $conn->error);
    }
}
?>