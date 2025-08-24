<?php
include("conexion.php");

// Procesar el formulario al enviar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre  = trim($_POST['nombre']);
    $correo  = trim($_POST['correo']); // Mantener el nombre igual al campo en el formulario
    $mensaje = trim($_POST['mensaje']);

    // Validar que no estén vacíos
    if (!empty($nombre) && !empty($correo) && !empty($mensaje)) {
        // Consulta segura con prepared statements
        $stmt = $conn->prepare("INSERT INTO contactos (nombre, correo, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $mensaje);

        if ($stmt->execute()) {
            echo "<p style='color:green'>✅ Mensaje enviado con éxito</p>";
        } else {
            echo "<p style='color:red'>❌ Error: " . $conn->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red'>⚠️ Todos los campos son obligatorios</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contacto</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header>
        <nav>
          <ul>
            <li><a href="index.php">INICIO</a></li>
            <li><a href="productos.php">PRODUCTOS</a></li>
            <li><a href="ofertas.php">OFERTAS</a></li>
            <li class="inicio"><a href="contacto.php">CONTACTO</a></li>
            <li><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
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
        <div class="hero-texto"></div>
      </section>

      <main>
        <h2>¿Necesitas ayuda? <br /> ¡Hablemos!</h2>
        <p>
          En SHOES STALY MARKET queremos que tu experiencia de compra sea cómoda, 
          rápida y con estilo. <br /><br />
          ¿Tienes dudas sobre tallas, envíos, métodos de pago o nuestros productos? 
          ¡Estamos listos para ayudarte!<br /><br />
          Horario de atención: Lunes a viernes de 9:00 a.m. a 6:00 p.m.<br /><br />
          Compra 100% segura desde la comodidad de tu hogar.<br /><br />
          Completa el formulario o escríbenos directamente y te responderemos lo antes posible.
        </p>
    
        <section class="contacto">
          <form method="POST" action="">
            <div>
              <label for="nombre">Nombre:</label><br />
              <input type="text" id="nombre" name="nombre" required />
            </div>
            <br />
    
            <div>
              <label for="correo">Email:</label><br /> <!-- Cambiado a 'correo' para coincidir con PHP -->
              <input type="email" id="correo" name="correo" required />
            </div>
            <br />
    
            <div>
              <label for="mensaje">Mensaje:</label><br />
              <textarea id="mensaje" name="mensaje" required></textarea>
            </div>
            <br />
    
            <button type="submit">ENVIAR</button>
          </form>
        </section>
      </main>
    
      <h3>Gracias por confiar en nosotros. En SHOES STALY MARKET, cada paso cuenta.</h3>

      <footer>
        <script src="script.js"></script>
        <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="Redes Sociales" />
      </footer>
</body>
</html>
