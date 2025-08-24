<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $usuario = trim($_POST['usuario']);
    $clave = $_POST['clave'];
    $confirmar = $_POST['confirmar'];

    // Validar contraseñas
    if ($clave !== $confirmar) {
        echo "<p style='color:red'>Las contraseñas no coinciden.</p>";
    } else {
        // Encriptar contraseña
        $clave_hash = password_hash($clave, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, correo, fecha_nacimiento, usuario, clave) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $correo, $fecha_nacimiento, $usuario, $clave_hash);

        if ($stmt->execute()) {
            echo "<p style='color:green'>Registro exitoso. <a href='inicio_de_sesion.php'>Iniciar sesión</a></p>";
        } else {
            echo "<p style='color:red'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
}
?>

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <nav>
      <ul>
        <li><a href="index.html">INICIO</a></li>
        <li><a href="productos.php">PRODUCTOS</a></li>
        <li><a href="ofertas.php">OFERTAS</a></li>
        <li><a href="contacto.html">CONTACTO</a></li>
        <li class="inicio"><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
        <li><a href="carrito.php">CARRITO</a></li>
        <li><a href="politicas.html">POLÍTICAS</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <img src="img/37.jpg" alt="logo" class="banner-img" />
  </section>

  <main class="registro">
    <h2>Crear cuenta</h2>
    <form method="POST" action="">
      <label>Nombre completo:</label>
      <input type="text" name="nombre" required><br>

      <label>Correo electrónico:</label>
      <input type="email" name="correo" required><br>

      <label>Fecha de nacimiento:</label>
      <input type="date" name="fecha_nacimiento" required><br>

      <label>Nombre de usuario:</label>
      <input type="text" name="usuario" required><br>

      <label>Contraseña:</label>
      <input type="password" name="clave" required><br>

      <label>Confirmar contraseña:</label>
      <input type="password" name="confirmar" required><br>

      <label>
        <input type="checkbox" name="terminos" required>
        Acepto los <a href="politicas.html" target="_blank">términos y condiciones</a>
      </label><br><br>

      <button type="submit">Crear cuenta</button>
    </form>
  </main>

  <footer>
    <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="Redes Sociales" />
  </footer>
</body>
</html>
