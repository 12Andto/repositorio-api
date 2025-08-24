<?php
// Archivo: politicas.php
// Aquí en el futuro puedes incluir conexión a BD o sesiones si lo necesitas
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Políticas</title>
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
        <li><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
        <li><a href="carrito.php">CARRITO</a></li>
        <li class="inicio"><a href="politicas.php">POLÍTICAS</a></li>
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
    <h2>Políticas y Condiciones de SHOES STALY MARKET</h2>
    <p>
      En SHOES STALY MARKET, la confianza y satisfacción de nuestros clientes es lo más importante. 
      Aquí encontrarás toda la información sobre nuestros términos de uso, políticas de compra, envío,
      cambios, devoluciones y protección de datos. Te invitamos a leer cuidadosamente nuestras políticas antes de 
      realizar tu compra para que tengas una experiencia segura, clara y sin sorpresas.
    </p>

    <div class="politicas">
      <h4>Políticas de Compra</h4>
      <ul>
        <li>Proceso de compra: Los clientes podrán realizar pedidos a través de nuestro sitio web seleccionando los productos deseados, agregándolos al carrito y completando el formulario de pago. Al confirmar su pedido, aceptan los términos y condiciones establecidos por la tienda.</li>
        <li>Disponibilidad de productos: Nos esforzamos por mantener actualizada la disponibilidad de nuestros productos. Sin embargo, en caso de falta de inventario luego de una compra, notificaremos al cliente para ofrecerle un cambio, reembolso o nueva fecha de entrega.</li>
        <li>Confirmación de pedidos: Una vez realizado el pedido, el cliente recibirá un correo de confirmación. Recomendamos revisar la carpeta de spam en caso de no recibirlo en la bandeja principal.</li>
      </ul>

      <h4>Políticas de Pago</h4>
      <ul>
        <li>Métodos de pago: Aceptamos pagos a través de tarjetas de crédito, tarjetas débito, transferencias bancarias y plataformas de pago seguras como PayPal o MercadoPago.</li>
        <li>Seguridad de datos: Garantizamos que todos los datos de pago son procesados a través de pasarelas de pago seguras, cumpliendo con las normativas de protección de datos.</li>
        <li>Moneda: Todos los precios están expresados en pesos colombianos (COP) e incluyen los impuestos aplicables.</li>
      </ul>

      <h4>Políticas de Envío</h4>
      <ul>
        <li>Cobertura: Realizamos envíos a todo el territorio nacional.</li>
        <li>Tiempos de entrega: Los pedidos serán procesados en un máximo de 48 horas hábiles y el tiempo estimado de entrega varía entre 3 a 7 días hábiles dependiendo de la ubicación del cliente.</li>
        <li>Costos de envío: Los costos de envío serán calculados automáticamente al finalizar la compra y pueden variar según la ciudad y el peso del pedido. Ofrecemos envíos gratuitos en compras superiores a $300,000 COP.</li>
        <li>Seguimiento de pedidos: Al despachar el producto, enviaremos un código de rastreo para que el cliente pueda seguir el estado de su envío.</li>
      </ul>

      <h4>Políticas de Devoluciones y Cambios</h4>
      <ul>
        <li>Condiciones para cambios y devoluciones: Aceptamos cambios y devoluciones dentro de los primeros 15 días calendario después de la entrega, siempre que el producto se encuentre en perfecto estado, sin uso, en su empaque original y con todas las etiquetas intactas.</li>
        <li>Procedimiento: Para solicitar un cambio o devolución, el cliente deberá contactarnos a través de nuestro correo de atención al cliente, indicando el número de pedido y motivo de la solicitud. Evaluaremos cada caso y daremos una respuesta en un plazo máximo de 5 días hábiles.</li>
        <li>Costos de devolución: En caso de devoluciones por errores nuestros (producto defectuoso, envío incorrecto), asumiremos los costos de transporte. Si el cambio se debe a una elección del cliente (por talla o color), el cliente deberá cubrir el costo de envío.</li>
      </ul>

      <h4>Políticas de Garantía</h4>
      <ul>
        <li>Cobertura de garantía: Ofrecemos garantía de 30 días por defectos de fabricación. No cubrimos daños ocasionados por mal uso, accidentes o desgaste natural.</li>
        <li>Proceso de reclamación: Para hacer efectiva la garantía, el cliente deberá enviar evidencia fotográfica del defecto y el número de pedido al correo de servicio al cliente. Analizaremos el caso y ofreceremos una solución en un máximo de 10 días hábiles.</li>
      </ul>

      <h4>Políticas de Privacidad</h4>
      <ul>
        <li>Protección de datos personales: Nos comprometemos a proteger la privacidad de nuestros clientes. Toda la información recopilada será utilizada únicamente para fines de procesamiento de pedidos, envíos y contacto directo.</li>
        <li>No compartimos información: Bajo ninguna circunstancia venderemos o compartiremos los datos personales de nuestros clientes con terceros no relacionados con el proceso de compra.</li>
      </ul>

      <h4>Políticas de Atención al Cliente</h4>
      <ul>
        <li>Horarios de atención: Nuestro equipo de servicio al cliente estará disponible de lunes a viernes de 9:00 a.m. a 6:00 p.m. y sábados de 9:00 a.m. a 1:00 p.m.</li>
        <li>Medios de contacto: Los clientes pueden comunicarse con nosotros a través del correo electrónico, número de WhatsApp o mediante el formulario de contacto en nuestra página web.</li>
        <li>Tiempo de respuesta: Nos comprometemos a responder todas las consultas en un plazo máximo de 24 horas hábiles.</li>
      </ul>

      <h4>Políticas de Promociones y Descuentos</h4>
      <ul>
        <li>Validez: Las promociones y descuentos son por tiempo limitado y estarán sujetos a las condiciones especificadas en cada campaña.</li>
        <li>No acumulables: Salvo indicación contraria, los descuentos no son acumulables con otras promociones vigentes.</li>
      </ul>
    </div>
  </main>

  <p>
    GRACIAS POR CONFIAR EN NOSOTROS <br />
    Si tienes alguna duda, no dudes en contactarnos. Estamos para ayudarte.
  </p>

  <footer>
    <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="Redes Sociales" />
  </footer>

  <script src="script.js"></script>
</body>
</html>
  