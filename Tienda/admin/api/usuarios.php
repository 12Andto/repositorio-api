<?php
// Mostrar errores en desarrollo (puedes quitar estas 2 líneas en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

include("../conexion.php");

function json_response($arr, $code = 200) {
    http_response_code($code);
    echo json_encode($arr, JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents("php://input");
$input = json_decode($raw, true);
if (!$input) {
    json_response(["status" => "error", "mensaje" => "Cuerpo JSON inválido o vacío"], 400);
}

$accion = $input["accion"] ?? "";

if ($accion === "registro") {
    $nombre  = trim($input["nombre"] ?? "");
    $correo  = trim($input["correo"] ?? "");
    $fecha   = trim($input["fecha_nacimiento"] ?? "");
    $usuario = trim($input["usuario"] ?? "");
    $claveP  = $input["clave"] ?? "";

    if ($nombre === "" || $correo === "" || $fecha === "" || $usuario === "" || $claveP === "") {
        json_response(["status" => "error", "mensaje" => "Faltan campos obligatorios"], 422);
    }

    $hash = password_hash($claveP, PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuarios (nombre, correo, fecha_nacimiento, usuario, clave) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        json_response(["status" => "error", "mensaje" => "Error preparando la consulta"], 500);
    }
    $stmt->bind_param("sssss", $nombre, $correo, $fecha, $usuario, $hash);

    if ($stmt->execute()) {
        json_response(["status" => "ok", "mensaje" => "Usuario registrado correctamente"]);
    } else {
        // 1062 => duplicado (correo o usuario)
        if ($conn->errno === 1062) {
            json_response(["status" => "error", "mensaje" => "Correo o usuario ya existen"], 409);
        }
        json_response(["status" => "error", "mensaje" => "Error en el registro"], 500);
    }
} elseif ($accion === "login") {
    $usuario = trim($input["usuario"] ?? "");
    $claveP  = $input["clave"] ?? "";
    if ($usuario === "" || $claveP === "") {
        json_response(["status" => "error", "mensaje" => "Usuario y clave son obligatorios"], 422);
    }

    $sql = "SELECT id, nombre, correo, rol, clave FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        json_response(["status" => "error", "mensaje" => "Error preparando la consulta"], 500);
    }
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->bind_result($id, $nombre, $correo, $rol, $hash);
    $stmt->fetch();
    $stmt->close();

    if ($hash && password_verify($claveP, $hash)) {
        json_response([
            "status" => "ok",
            "mensaje" => "Autenticación satisfactoria",
            "usuario" => [
                "id" => $id,
                "nombre" => $nombre,
                "correo" => $correo,
                "rol" => $rol,
                "usuario" => $usuario
            ]
        ]);
    } else {
        json_response(["status" => "error", "mensaje" => "Credenciales incorrectas"], 401);
    }
} else {
    json_response(["status" => "error", "mensaje" => "Acción no válida"], 400);
}

$conn->close();
