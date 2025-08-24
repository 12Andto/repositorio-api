<?php
include("conexion.php");

// Consulta todos los productos
$resultado = $conn->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SHOES STALY MARKET</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <header>
    <nav>
      <ul>
        <li class="inicio"><a href="index.php">INICIO</a></li>
        <li><a href="productos.php">PRODUCTOS</a></li>
        <li><a href="ofertas.php">OFERTAS</a></li>
        <li><a href="contacto.php">CONTACTO</a></li>
        <li><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
        <li><a href="carrito.php">CARRITO</a></li>
        <li><a href="politicas.php">POLÍTICAS</a></li>
        <li>
          <div class="barra">
            <input type="text" name="buscar" id="buscador" placeholder="Buscar..." />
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

  <div class="menu-categorias">
    <h2>Bienvenid@ a SHOES STALY MARKET</h2>
    <p>Donde cada paso cuenta</p>
    <p>
      En nuestra tienda online encontrarás una amplia selección de zapatos para cada ocasión,
      ya sea que busques ese par perfecto para el día a día o algo especial para una ocasión única.
    </p>
  </div>

  <main>
    <section class="productos">
      <h2>Productos destacados</h2>
      <div class="galeria">
        <?php while($producto = $resultado->fetch_assoc()): ?>
          <div class="producto" data-categoria="<?php echo $producto['categoria']; ?>">
            <img src="img/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>" />
            <button class="ver-mas">Ver más</button>
            <div class="detalle-producto oculto">
              <p>
                <?php echo $producto['descripcion']; ?><br>
                Precio: $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
              </p>
              <p>
                Talla: <input type="number" value="<?php echo $producto['talla_min']; ?>" min="<?php echo $producto['talla_min']; ?>" id="talla" /><br />
                Color:
                <select name="color" id="color">
                  <?php foreach(explode(',', $producto['colores']) as $color): ?>
                    <option value="<?php echo trim($color); ?>"><?php echo ucfirst(trim($color)); ?></option>
                  <?php endforeach; ?>
                </select><br />
                Cantidad: <input type="number" value="1" min="1" id="cantidad" /><br />
              </p>
              <button class="agregar-carrito" 
                data-nombre="<?php echo $producto['nombre']; ?>" 
                data-precio="<?php echo $producto['precio']; ?>">
                Agregar al carrito
              </button>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </section>
  </main>

  <div class="menu-categorias">
    <p>Estilo, comodidad y calidad al alcance de un clic.</p>
  </div>

  <footer>
    <img src="https://www.ablaempleo.es/wp-content/uploads/tamano-fotos-redes-sociales-1.png" class="imagens" alt="" />
  </footer>

  <script src="script.js"></script>
</body>
</html>
