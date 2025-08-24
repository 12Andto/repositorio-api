<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir el correo del formulario
    $correo = trim($_POST['correo']); // ahora el name del input será "correo"

    // Consulta segura usando prepared statements
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        echo "<p style='color:green'>Usuario encontrado. (Aquí iría el envío de correo para recuperar la contraseña)</p>";
    } else {
        echo "<p style='color:red'>No existe un usuario con ese correo.</p>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Recuperar Contraseña</title>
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
            <li><a href="carrito.php">CARRITO</a></li>
            <li><a href="politicas.php">POLÍTICAS</a></li>
            <li>
              <div class="barra">
                <form action="buscar.php" method="get">
                    <input type="text" name="buscar" placeholder="Buscar" />
                    <button type="submit">Buscar</button>
                </form>
              </div>
            </li>
          </ul>
        </nav>
    </header>

    <section class="hero">
        <img src="img/37.jpg" alt="logo" class="banner-img" />
    </section>

    <section class="recuperar">
        <h2>¿Olvidaste tu contraseña?</h2>
        <p>Ingresa tu correo electrónico y te enviaremos instrucciones para restablecer tu contraseña.</p>
    
        <form id="recuperarForm" action="recuperar_contrasena.php" method="post">
          <label for="correo">Correo electrónico:</label>
          <input type="email" id="correo" name="correo" required /><br /><br />
    
          <button type="submit">Enviar instrucciones</button>
        </form>
    
        <p><a href="inicio_de_sesion.php">Volver al inicio de sesión</a></p>
    </section>

    <footer>
        <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="" />
    </footer>
</body>
</html>
