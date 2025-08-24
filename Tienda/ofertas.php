<?php
include("conexion.php");
session_start();

// Consulta: productos con descuento mayor a 0
$sql = "SELECT * FROM productos WHERE descuento > 0";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas - SHOES STALY MARKET</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="index.php">INICIO</a></li>
            <li><a href="productos.php">PRODUCTOS</a></li>
            <li class="activo"><a href="ofertas.php">OFERTAS</a></li>
            <li><a href="contacto.php">CONTACTO</a></li>
            <li><a href="inicio_de_sesion.php">INICIO DE SESIÓN</a></li>
            <li><a href="carrito.php">CARRITO</a></li>
            <li><a href="politicas.php">POLÍTICAS</a></li>
            <li>
                <div class="barra">
                    <form action="buscar.php" method="get">
                        <input type="text" name="buscar" placeholder="Buscar...">
                        <button type="submit">Buscar</button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>
</header>

<section class="hero">
    <img src="img/37.jpg" alt="logo" class="banner-img">
</section>

<main>
    <h2>OFERTAS ESPECIALES</h2>
    <p>¡Aprovecha nuestras promociones antes de que se agoten!</p>

    <section class="productos">
        <div class="galeria">
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while ($producto = $resultado->fetch_assoc()): ?>
                    <?php
                        $precio_descuento = $producto['precio'] - ($producto['precio'] * $producto['descuento'] / 100);
                        $colores = explode(",", $producto['colores']);
                        $tallas = explode("-", $producto['tallas']); // Ej: "36-40"
                        $talla_min = isset($tallas[0]) ? $tallas[0] : 35;
                        $talla_max = isset($tallas[1]) ? $tallas[1] : $talla_min;
                    ?>
                    <div class="producto">
                        <img src="img/<?php echo htmlspecialchars($producto['imagen']); ?>" 
                             alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                        
                        <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                        <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <p><small>Material:</small> <?php echo htmlspecialchars($producto['material']); ?></p>

                        <p class="precio-anterior">
                            Antes: <del>$<?php echo number_format($producto['precio'], 0, ',', '.'); ?></del>
                        </p>
                        <p class="precio-oferta">
                            Ahora: <strong>$<?php echo number_format($precio_descuento, 0, ',', '.'); ?></strong>
                        </p>

                        <form action="agregar_carrito.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                            <label>Talla:</label>
                            <input type="number" name="talla" value="<?php echo $talla_min; ?>" min="<?php echo $talla_min; ?>" max="<?php echo $talla_max; ?>">
                            
                            <label>Color:</label>
                            <select name="color">
                                <?php foreach ($colores as $color): ?>
                                    <option value="<?php echo trim($color); ?>"><?php echo trim($color); ?></option>
                                <?php endforeach; ?>
                            </select>

                            <label>Cantidad:</label>
                            <input type="number" name="cantidad" value="1" min="1">

                            <button type="submit">Agregar al carrito</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No hay ofertas disponibles en este momento.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> SHOES STALY MARKET - Todos los derechos reservados</p>
</footer>

</body>
</html>
