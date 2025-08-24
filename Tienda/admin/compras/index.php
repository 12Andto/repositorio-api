<?php
include("../../conexion.php");
$resultado = $conn->query("SELECT * FROM pedidos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Administrar Pedidos</title>
  <link rel="stylesheet" href="../../styles.css">
</head>
<body>
  <header>
    <nav>
      <ul>
        <li><a href="../index.php">ADMIN</a></li>
        <li><a href="../productos/index.php">PRODUCTOS</a></li>
        <li><a href="index.php">PEDIDOS</a></li>
        <li><a href="../usuarios/index.php">USUARIOS</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h1>Listado de Pedidos</h1>
    <table border="1" cellpadding="10">
      <tr><th>ID</th><th>Cliente</th><th>Total</th><th>Estado</th></tr>
      <?php while($p = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['cliente'] ?></td>
        <td>$<?= number_format($p['total'],0,',','.') ?></td>
        <td><?= $p['estado'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </main>
</body>
</html>
