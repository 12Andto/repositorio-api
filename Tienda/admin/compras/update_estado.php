<?php 
session_start();
include("../../conexion.php");

if (!isset($_SESSION['usuario_id']) || ($_SESSION['rol'] ?? '') !== "admin") {
    header("Location: ../../inicio_de_sesion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['estado'])) {
    $id = intval($_POST['id']);
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("UPDATE compras SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
