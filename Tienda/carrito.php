<?php
include("conexion.php");
session_start();

// Verificar sesión activa
if (!isset($_SESSION['usuario_id'])) {
    echo "<p style='color:red'>⚠️ Debes iniciar sesión para ver tu carrito.</p>";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Agregar producto al carrito desde productos.php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['producto_id'])) {
    $producto_id = intval($_POST['producto_id']);

    // Verificar si el producto existe
    $stmt = $conn->prepare("SELECT id FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Evitar duplicados
        $stmt = $conn->prepare("
            INSERT INTO carrito (usuario_id, producto_id)
            SELECT ?, ?
            FROM DUAL
            WHERE NOT EXISTS (
                SELECT 1 FROM carrito WHERE usuario_id = ? AND producto_id = ?
            )
        ");
        $stmt->bind_param("iiii", $usuario_id, $producto_id, $usuario_id, $producto_id);
        $stmt->execute();
        echo "<p style='color:green'>✅ Producto agregado al carrito.</p>";
    } else {
        echo "<p style='color:red'>❌ El producto no existe.</p>";
    }
    $stmt->close();
}

// Consultar contenido del carrito
$stmt = $conn->prepare("
    SELECT productos.id, productos.nombre, productos.precio 
    FROM carrito 
    JOIN productos ON carrito.producto_id = productos.id 
    WHERE carrito.usuario_id = ?
");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito de Compras</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
  <nav>
    <ul>
      <li><a href="index.php">INICIO</a></li>
      <li><a href="productos.php">PRODUCTOS</a></li>
      <li><a href="ofertas.php">OFERTAS</a></li>
      <li><a href="contacto.php">CONTACTO</a></li>
      <li><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
      <li class="inicio"><a href="carrito_de_compras.php">CARRITO</a></li>
      <li><a href="politicas.php">POLÍTICAS</a></li>
    </ul>
  </nav>
</header>

<section class="hero">
  <img src="img/37.jpg" alt="logo" class="banner-img">
</section>

<main>
  <h2>🛒 Tu carrito de compras</h2>

  <?php
  if ($resultado->num_rows > 0) {
      $total = 0;
      echo "<ul>";
      while ($fila = $resultado->fetch_assoc()) {
          echo "<li>{$fila['nombre']} - $ {$fila['precio']}
              <form method='POST' action='eliminar_del_carrito.php' style='display:inline'>
                  <input type='hidden' name='producto_id' value='{$fila['id']}'>
                  <button type='submit'>❌ Eliminar</button>
              </form>
          </li>";
          $total += $fila['precio'];
      }
      echo "</ul>";
      echo "<h3>Total: $ " . number_format($total, 2) . "</h3>";
  } else {
      echo "<p>Tu carrito está vacío.</p>";
  }
  ?>

  <form method="POST" action="vaciar_carrito.php">
    <button type="submit">🗑 Vaciar carrito</button>
  </form>

  <hr>

  <h2>📦 Datos para el envío</h2>
  <form id="form-envio" method="POST" action="procesar_compra.php">
    <label>Nombre completo:<br><input type="text" name="nombre" required></label><br>
    <label>Teléfono:<br><input type="tel" name="telefono" required></label><br>
    <label>Email:<br><input type="email" name="email" required></label><br>
    <label>Dirección:<br><input type="text" name="direccion" required></label><br>
    <label>Ciudad:<br><input type="text" name="ciudad" required></label><br>
    <label>Departamento:<br><input type="text" name="departamento" required></label><br>
    <label>Código Postal:<br><input type="text" name="codigo_postal" required></label><br>
    <button type="submit">💳 Finalizar compra</button>
  </form>
</main>

<footer>
  <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="Redes Sociales">
</footer>

</body>
</html>
