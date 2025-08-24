<?php
header("Content-Type: application/json");
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Método no permitido. Usa POST"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$usuario    = $data["usuario"] ?? '';
$contrasena = $data["contrasena"] ?? '';

if (empty($usuario) || empty($contrasena)) {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario y contraseña requeridos"
    ]);
    exit;
}

$sql = "SELECT contrasena FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Error en la preparación de la consulta"
    ]);
    exit;
}

$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Verificar contraseña
    if (password_verify($contrasena, $row["contrasena"])) {
        echo json_encode([
            "status" => "ok",
            "message" => "Autenticación satisfactoria"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Contraseña incorrecta"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario no encontrado"
    ]);
}
?>
