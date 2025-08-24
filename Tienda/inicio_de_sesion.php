<?php
include("conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $clave  = trim($_POST['password']); // Coincide con el name del input

    // Consulta segura con prepare
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        // Verifica la contraseña encriptada
        if (password_verify($clave, $usuario['clave'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            header("Location: index.php");
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inicio de sesión</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <nav>
      <ul>
        <li><a href="index.php">INICIO</a></li>
        <li><a href="productos.php">PRODUCTOS</a></li>
        <li><a href="ofertas.php">OFERTAS</a></li>
        <li><a href="contacto.php">CONTACTO</a></li>
        <li class="inicio"><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
        <li><a href="carrito_de_compras.php">CARRITO</a></li>
        <li><a href="politicas.php">POLÍTICAS</a></li>
        <li>
          <div class="barra">
            <input type="text" name="buscar" id="buscador" placeholder="Buscar" />
            <button onclick="buscar()">Buscar</button>
          </div>
        </li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <img src="img/37.jpg" alt="logo" class="banner-img" />
  </section>

  <div class="ingresar">
    <main>
      <h2>Ingresar</h2>
      <h5>Inicia sesión para continuar</h5>
      <br />
      <section>
        <form id="loginForm" action="" method="post">
          <div>
            <label for="correo">Correo:</label><br />
            <input type="email" id="correo" name="correo" required />
          </div>
          <br />
          <div>
            <label for="password">Contraseña:</label><br />
            <input type="password" id="password" name="password" required />
          </div>
          <br />
          <button type="submit">INGRESAR</button>
        </form>
        <br />
      </section>
      <p>¿Olvidaste tu contraseña? <a href="olvidaste_la_contraseña.php">Haz clic aquí</a></p>
      <p>¿No tienes cuenta? <a href="registrate.php">Regístrate aquí</a></p>
    </main>
  </div>

  <footer>
    <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="Redes Sociales" />
  </footer>

  <script src="script.js"></script>
</body>
</html>
