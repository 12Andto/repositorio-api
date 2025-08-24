<?php
include("../../conexion.php");
$resultado = $conn->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Administrar Productos - SHOES STALY MARKET</title>
  <link rel="stylesheet" href="../../styles.css" />
</head>

<body>
  <header>
    <nav>
      <ul>
        <li><a href="../index.php">ADMIN</a></li>
        <li><a href="index.php">PRODUCTOS</a></li>
        <li><a href="../pedidos/index.php">PEDIDOS</a></li>
        <li><a href="../usuarios/index.php">USUARIOS</a></li>
        <li><a href="../../index.php">TIENDA</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <img src="../../img/37.jpg" alt="logo" class="banner-img" />
    <div class="hero-texto">
      <h2>Administrar Productos</h2>
      <p>Gestiona tu inventario de manera fácil y rápida</p>
    </div>
  </section>

  <main>
    <section class="productos">
      <a href="crear.php" class="btn-agregar">➕ Agregar nuevo producto</a>
      
      <div class="tabla-contenedor">
        <table border="1" cellpadding="10">
          <thead>
            <tr>
              <th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($p = $resultado->fetch_assoc()): ?>
            <tr>
              <td><?= $p['id'] ?></td>
              <td><?= $p['nombre'] ?></td>
              <td>$<?= number_format($p['precio'],0,',','.') ?></td>
              <td><?= $p['categoria'] ?></td>
              <td>
                <a href="editar.php?id=<?= $p['id'] ?>">✏️ Editar</a> | 
                <a href="eliminar.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar producto?')">🗑️ Eliminar</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <div class="menu-categorias">
    <p>Control total de tus productos desde un solo lugar.</p>
  </div>

  <footer>
    <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="redes" />
  </footer>
</body>
</html>
