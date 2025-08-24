<?php
include("../../conexion.php");
$resultado = $conn->query("SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Administrar Usuarios</title>
  <link rel="stylesheet" href="../../styles.css">
</head>
<body>
  <header>
    <nav>
      <ul>
        <li><a href="../index.php">ADMIN</a></li>
        <li><a href="../productos/index.php">PRODUCTOS</a></li>
        <li><a href="../pedidos/index.php">PEDIDOS</a></li>
        <li><a href="index.php">USUARIOS</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h1>Listado de Usuarios</h1>
    <table border="1" cellpadding="10">
      <tr><th>ID</th><th>Nombre</th><th>Email</th></tr>
      <?php while($u = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['nombre'] ?></td>
        <td><?= $u['correo'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </main>
</body>
</html>
