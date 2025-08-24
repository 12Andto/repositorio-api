<?php
include("conexion.php");
session_start();

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    exit("No autorizado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['producto_id'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $producto_id = intval($_POST['producto_id']);

    $stmt = $conn->prepare("DELETE FROM carrito WHERE usuario_id = ? AND producto_id = ?");
    $stmt->bind_param("ii", $usuario_id, $producto_id);
    $stmt->execute();
    $stmt->close();
}

// Redirigir al carrito
header("Location: carrito_de_compras.php");
exit;
?>
