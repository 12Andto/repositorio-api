document.addEventListener("DOMContentLoaded", function () {

  // --- Ver más / Ver menos ---
  document.querySelectorAll('.ver-mas').forEach(boton => {
    boton.addEventListener('click', () => {
      const detalle = boton.nextElementSibling;
      if (!detalle) return; // Evitar errores si no existe
      detalle.classList.toggle("oculto");
      boton.textContent = detalle.classList.contains("oculto") ? "Ver más" : "Ver menos";
    });
  });

  // --- Botones Agregar al carrito ---
  document.querySelectorAll('.agregar-carrito').forEach(boton => {
    boton.addEventListener('click', (e) => {
      const detalle = e.target.closest('.detalle-producto');
      if (!detalle) return;

      const productoDiv = detalle.closest('.producto');
      const imagen = productoDiv?.querySelector('img');
      const nombreProducto = imagen?.alt || "Producto sin nombre";
      const imagenSrc = imagen?.src || "";

      const descripcion = detalle.querySelector('p')?.innerText.trim() || "";
      const precioTexto = descripcion.match(/Precio:\s*\$([\d,.]+)/);
      const precio = precioTexto ? parseFloat(precioTexto[1].replace(/,/g, "")) : 0;

      const talla = detalle.querySelector('#talla')?.value || "";
      const color = detalle.querySelector('#color')?.value || "";
      const cantidad = parseInt(detalle.querySelector('#cantidad')?.value || "0");

      if (cantidad < 1) {
        alert('Cantidad inválida');
        return;
      }

      const producto = {
        nombre: nombreProducto,
        descripcion,
        precio,
        talla,
        color,
        cantidad,
        imagen: imagenSrc
      };

      agregarAlCarrito(producto);
    });
  });

  // --- Mostrar carrito ---
  if (document.getElementById("carrito-contenido")) {
    mostrarCarrito();
  }

  // --- Formulario de contacto ---
  const formContacto = document.getElementById("contactForm");
  if (formContacto) {
    formContacto.addEventListener("submit", function (e) {
      e.preventDefault();
      alert("¡Mensaje enviado con éxito! Nos pondremos en contacto contigo pronto.");
      formContacto.reset();
    });
  }

  // --- Recuperación de contraseña ---
  const formRecuperar = document.querySelector("form[action='recuperar_contrasena.php']");
  if (formRecuperar) {
    formRecuperar.addEventListener("submit", function (e) {
      e.preventDefault();
      alert("A tu correo hemos enviado las instrucciones.");
      formRecuperar.reset();
    });
  }

  // --- Registro de usuario ---
  const formRegistro = document.getElementById("registroForm");
  if (formRegistro) {
    formRegistro.addEventListener("submit", function (e) {
      e.preventDefault();
      const nombre = document.getElementById("nombre").value;
      const email = document.getElementById("email").value;
      const password = document.getElementById("contrasena").value;
      const confirmar = document.getElementById("confirmar").value;

      if (password !== confirmar) {
        alert("Las contraseñas no coinciden");
        return;
      }

      registrarUsuario(nombre, email, password);
      formRegistro.reset();
    });
  }

  // --- Inicio de sesión ---
  const formLogin = document.getElementById("loginForm");
  if (formLogin) {
    formLogin.addEventListener("submit", function (e) {
      e.preventDefault();
      const email = document.getElementById("login-email").value;
      const password = document.getElementById("login-contrasena").value;
      iniciarSesion(email, password);
    });
  }

  // --- Botón de pago ---
  const btnPagar = document.getElementById("btnPagar");
  if (btnPagar) {
    btnPagar.addEventListener("click", function () {
      procesarPago();
    });
  }
});

// ---------------- FUNCIONES ----------------

function agregarAlCarrito(producto) {
  const carrito = obtenerCarrito();
  const index = carrito.findIndex(item =>
    item.nombre === producto.nombre &&
    item.talla === producto.talla &&
    item.color === producto.color
  );

  if (index > -1) {
    carrito[index].cantidad += producto.cantidad;
  } else {
    carrito.push(producto);
  }

  guardarCarrito(carrito);
  alert(`Agregado al carrito:\n${producto.nombre}\nTalla: ${producto.talla}\nColor: ${producto.color}\nCantidad: ${producto.cantidad}\nPrecio: $${producto.precio}`);
}

function
