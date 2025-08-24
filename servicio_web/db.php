<?php
header("Content-Type: application/json");
// Configuración de conexión a la base de datos
$host = "localhost";
$user = "root"; // tu usuario de phpMyAdmin
$pass = "";     // tu contraseña de phpMyAdmin (vacía si no configuraste)
$db   = "servicio_web";

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Error en la conexión: " . $conn->connect_error]));
}
?>
