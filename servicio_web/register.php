<?php
// Activar errores en desarrollo (quitar en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include "db.php"; // conexión a la base de datos

// Verificar método HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405); // 405 = Método no permitido
    echo json_encode([
        "status" => "error",
        "message" => "Método no permitido. Usa POST"
    ]);
    exit;
}

// Recibir datos en JSON desde Postman
$data = json_decode(file_get_contents("php://input"), true);

$usuario    = $data["usuario"] ?? '';
$contrasena = $data["contrasena"] ?? '';

// Validar datos
if (empty($usuario) || empty($contrasena)) {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario y contraseña requeridos"
    ]);
    exit;
}

// Encriptar contraseña
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

// Insertar en la base de datos
$sql = "INSERT INTO usuarios (usuario, contrasena) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Error en la preparación de la consulta: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ss", $usuario, $hash);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "ok",
        "message" => "Usuario registrado correctamente"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Error al registrar usuario: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
