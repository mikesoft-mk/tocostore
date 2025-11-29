<?php
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['idvendedor'])) {
  header("Location: login.php"); // si no está logueado
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TIENDA TOCO STORE</title>
  <link rel="stylesheet" href="../../public/css/esbarrala.css">
  <link rel="stylesheet" href="../../public/css/ingresar.css">
  <link rel="stylesheet" href="../../public/css/datoscliente.css">
  <link rel="stylesheet" href="../../public/css/ventas.css">
  <!--ICONOS EN LINEA-->
  <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
  <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>

</head>

<body class="body">
  <aside class="cuerpobarra">
    <ul class="listabarra">
      <li class="elementosbarra logobarra">
        <img src="../../public/images/carrito-de-compras.png" alt="" class="logo">
        <div class="barraocultar">
          <p>TIENDATOCOSTORE</p>
        </div>
      </li>
      <li class="elementosbarra">
        <div class="logor"><i class='bxr  bx-edit'></i> </div>
        <a href="registrar.php" class="textoculto">Registrar</a>
      </li>
      <li class="elementosbarra">
        <div class="logor"><i class='bxr  bx-dollar-circle'></i> </div>
        <a href="#" class="textoculto">Ventas</a>
      </li>
      <li class="elementosbarra">
        <div class="logor"><i class='bxr  bx-list-ul-square'></i> </div>
        <a class="textoculto" href="registros.php">DATOS</a>
      </li>
      <li class="elementosbarra">
        <div class="logor"><i class='bxr  bx-form'></i> </div>
        <a class="textoculto" href="datosventa.php">Reportes</a>
      </li>
      <li class="elementosbarra">
        <div class="logor"><i class='bxr  bx-form'></i> </div>
        <a href="salir.php" class="textoculto">Cerrar Sesion</a>
      </li>
      <li class="elementosbarra usuario">
        <img src="../../public/images/usuario-100.png" alt="" class="logo">
        <p class="textoculto text"><?php echo htmlspecialchars($_SESSION['nombresven']); ?></p>
      </li>
    </ul>
  </aside>
  <div class="ventageneral" id="ventageneral">
    <div class="posicionventa1">
      <div id="ventanavent1">
        <form action="javascript:void(0);" onsubmit="app.guardar()" class=" formulariogeneral">
          <h2 class="titulo">AGREGAR PRODUCTOS</h2>
          <input type="hidden" id="iddetalle" class="cliente inputgeneral">
          <input type="number" id="cantidad" placeholder="Ingrese la cantidad Ud." class="cliente inputgeneral" required>
          <input type="hidden" id="idproducto" placeholder="Ingrese el PRODUCTO" class="cliente inputgeneral" required>
          <input type="text" id="productoInput" list="listaProductos" class="cliente inputgeneral" placeholder="Buscar producto...">

          <!-- Datalist dinámico -->
          <datalist id="listaProductos" class="cliente inputgeneral"></datalist>
          <!--<select id="idproducto" name="idproducto" class="cliente inputgeneral"></select>-->
          <!--<input type="number" id="subtotal" step="0.01" placeholder="subtotal" class="cliente inputgeneral">  -->
          <input type="number" id="preciounitario" step="0.01" placeholder="Ingrese precio unitario" class="cliente inputgeneral" required>
          <input type="number" id="idventa" placeholder="Ingrese el id venta" class="cliente inputgeneral">
          <button type="submit" class="botonin boton">AGREGAR/GUARDAR</button>
          <button type="reset" value="CANCELAR" class="botonca boton" onclick="limpiarProducto()">CANCELAR</button>
        </form>

      </div>
      <div id="ventanavent2">
        <form action="javascript:void(0);" onsubmit="app.cobrarventa()" class=" formulariogeneral">
          <h2 class="titulo">REGISTRAE VENTA</h2>
          <input type="hidden" id="idventa" class="cliente inputgeneral">
          <select id="idcliente" name="idcliente" class="cliente inputgeneral"></select>
          <input type=hidden id="idvendedor" name="idvendedor" class="cliente inputgeneral">
          <input type="text" id="nombresven" name="nombresven" class="cliente inputgeneral" value="<?php echo htmlspecialchars($_SESSION['nombresven']); ?>" disabled>
          <input type="datetime-local" id="fechaventa" class="cliente inputgeneral" disabled>
          <input type="number" id="totalventa" step="0.01" class="cliente inputgeneral" value="0.00" disabled>
          <button type="submit" class="botonin boton">COBRAR/GUARDAR</button>
          <button type="reset" class="botonca boton">CANCELAR</button>
        </form>

      </div>

      <script>
        window.onload = function() {
          //cargarProductos();
          cargarCliente();
          cargarVendedor();
          cargarFecha();
        };

        function cargarFecha() {
          let ahora = new Date();

          let año = ahora.getFullYear();
          let mes = String(ahora.getMonth() + 1).padStart(2, '0');
          let dia = String(ahora.getDate()).padStart(2, '0');
          let hora = String(ahora.getHours()).padStart(2, '0'); // hora local
          let min = String(ahora.getMinutes()).padStart(2, '0');

          // formato exacto para datetime-local → YYYY-MM-DDTHH:MM
          let formato = `${año}-${mes}-${dia}T${hora}:${min}`;

          document.getElementById("fechaventa").value = formato;
        }

        function cargarCliente() {
          fetch("../models/obtenercli.php")
            .then(res => res.json())
            .then(data => {
              let opciones = "<option value=''>Seleccione el Cliente</option>";

              data.forEach(cli => {
                opciones += `<option value="${cli.idcliente}">${cli.nombrescliente}</option>`;
              });

              document.getElementById("idcliente").innerHTML = opciones;
            })
            .catch(error => console.log(error));
        }

        function cargarVendedor() {
          let nombre = document.getElementById("nombresven").value;

          fetch("../models/obtenerven.php?nombre=" + encodeURIComponent(nombre))
            .then(res => res.json())
            .then(data => {
              if (data && data.idvendedor) {
                // Guardamos el id en el input oculto
                document.getElementById("idvendedor").value = data.idvendedor;
              }
            });

          // Importante: como fetch es asíncrono, usamos return false en el form y enviamos manualmente
        }
        // 1️⃣ Llenar select de productos
        function cargarProductos() {
          fetch("../models/obtenerprod.php")
            .then(res => res.json())
            .then(data => {
              let opciones = "<option value=''>Seleccione un producto</option>";

              data.forEach(prod => {
                opciones += `<option value="${prod.idproducto}">${prod.nombreproducto}</option>`;
              });

              document.getElementById("idproducto").innerHTML = opciones;
            });
        }

        // 2️⃣ Cuando el usuario cambia de producto → cargar precio automático
        document.getElementById("idproducto").addEventListener("change", function() {

          let idprod = this.value;

          if (idprod === "") {
            document.getElementById("preciounitario").value = "";
            return;
          }

          let form = new FormData();
          form.append("idproducto", idprod);

          fetch("../models/precioprod.php", {
              method: "POST",
              body: form
            })
            .then(res => res.json())
            .then(data => {
              document.getElementById("preciounitario").value = data.precioproducto;
            })
            .catch(err => console.log(err));
        });

        // script PARA BUSCAR PRODUCTO
      </script>

      <script>
        const input = document.getElementById("productoInput");
        const datalist = document.getElementById("listaProductos");
        const hiddenId = document.getElementById("idproducto");

        // Cada vez que el usuario escribe
        input.addEventListener("input", () => {
          let term = input.value;

          if (term.length > 1) {
            let form = new FormData();
            form.append("term", term);

            fetch("../controllers/listas/buscarprod2.php", {
                method: "POST",
                body: form
              })
              .then(res => res.json())
              .then(data => {

                console.log("Respuesta JSON:", data);
                datalist.innerHTML = ""; // limpiar opciones
                data.forEach(item => {
                  let option = document.createElement("option");
                  option.value = item.nombreproducto; // lo que ve el usuario
                  option.dataset.id = item.idproducto; // guardamos el id
                  datalist.appendChild(option);
                });
              })
              .catch(err => console.error(err));
          }
        });

        // Cuando seleccionas un producto del datalist
        document.getElementById("productoInput").addEventListener("change", function() {
          let selectedOption = Array.from(document.getElementById("listaProductos").options)
            .find(opt => opt.value === this.value);

          if (selectedOption) {
            document.getElementById("idproducto").value = selectedOption.dataset.id;
            // 👇 aquí se dispara el evento change del idproducto
            document.getElementById("idproducto").dispatchEvent(new Event("change"));
          }
        });

        document.getElementById("idproducto").addEventListener("change", function() {

          let idprod = this.value;

          if (idprod === "") {
            document.getElementById("preciounitario").value = "";
            return;
          }

          let form = new FormData();
          form.append("idproducto", idprod);

          fetch("../models/precioprod.php", {
              method: "POST",
              body: form
            })
            .then(res => res.json())
            .then(data => {
              document.getElementById("preciounitario").value = data.precioproducto;
            })
            .catch(err => console.log(err));
        });
      </script>
    </div>
    <div class="posicionventa2">
      <div class="tablaventa1">
        <h2>Ventas Realizadas</h2>
        <table class="clasetablacliente clasetablageneral" id="tablacliente" border="0">
          <thead class="thead">
            <tr>
              <th>ID Detalle-Venta</th>
              <th>ID Venta</th>
              <th>ID Producto</th>
              <th>Nombre Producto</th>
              <th>Cantidad</th>
              <th>Precio X Und.</th>
              <th>Sub Total</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody class="tablabody" id="tbodydetalle">

          </tbody>
          <tfoot class="">
          </tfoot>

        </table>
      </div>
      <div class="tablaventa2">
        <h2>Ventas Realizadas</h2>
        <table class="clasetablacliente clasetablageneral" id="tablacliente" border="0">
          <thead class="thead">
            <tr>
              <th>ID Venta</th>
              <th>Total de la Venta</th>
              <th>Fecha De la Venta</th>
              <th>Id cliente</th>
              <th>Nombre Cl.</th>
              <th>ID Vendedor</th>
              <th>Nombre Ven.</th>
            </tr>
          </thead>
          <tbody class="tablabody" id="tbodyventa">

          </tbody>
          <tfoot class="">
            <tr>
              <td></td>
            </tr>
          </tfoot>

        </table>
      </div>
    </div>
    <button type="submit" class="btnnuevo boton" onclick="app.nuevaventa()">NUEVA VENTA</button>
  </div>
  <script src="../assets/codeventade.js"></script>
</body>

</html>