<?php
// Datos de conexión a la base de datos
$host = "localhost";
$user = "root";        // Usuario por defecto en XAMPP
$pass = "";            // Contraseña por defecto (vacía)
$db   = "tienda_zapatos"; // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Forzar uso de UTF-8 para evitar problemas con acentos/ñ
if (!$conn->set_charset("utf8")) {
    die("❌ Error configurando codificación UTF-8: " . $conn->error);
}
?>
