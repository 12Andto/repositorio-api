<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['usuario_id'])) {
    exit("No autorizado.");
}

$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("DELETE FROM carrito WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$stmt->close();

header("Location: carrito_de_compras.php");
exit;
