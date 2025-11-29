<?php
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['idvendedor'])) {
    header("Location: login.php"); // si no está logueado
    exit();
}

// Verificar rol
if ($_SESSION['rol'] !== 'Administrador') {
    echo "<script>alert('Acceso solo a Administrador 🚫');
            window.location.href = 'registros.php';        
    </script>";
    
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TIENDA TOCO STORE</title>
    <link rel="stylesheet" href="../../public/css/esbarrala.css" />
    <link rel="stylesheet" href="../../public/css/datoscliente.css" />
    <!--ICONOS EN LINEA-->
    <link
      href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css"
      rel="stylesheet"
    />
    <link href="/website/css/uicons-outline-rounded.css" rel="stylesheet" />
  </head>
  <body class="body">
    <aside class="cuerpobarra">
      <ul class="listabarra">
        <li class="elementosbarra logobarra">
          <img src="../../public/images/carrito-de-compras.png" alt="" class="logo" />
          <div class="barraocultar">
            <p>TIENDATOCOSTORE</p>
          </div>
        </li>
        <li class="elementosbarra">
          <div class="logor"><i class="bxr bx-edit"></i></div>
          <a href="registrar.php" class="textoculto">Registrar</a>
        </li>
        <li class="elementosbarra">
          <div class="logor"><i class="bxr bx-dollar-circle"></i></div>
          <a href="ingresarvent.php" class="textoculto">Ventas</a>
        </li>
        <li class="elementosbarra">
          <div class="logor"><i class="bxr bx-list-ul-square"></i></div>
          <a class="textoculto" href="registros.php">Datos</a>
        </li>
        <li class="elementosbarra">
          <div class="logor"><i class="bxr bx-form"></i></div>
          <a class="textoculto" href="datosventa.php">Reportes</a>
        </li>
        <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-form'  ></i> </div>
                <a href="salir.php" class="textoculto">Cerrar Sesion</a>
            </li>
        <li class="elementosbarra usuario">
                <img src="../../public/images/usuario-100.png" alt="" class="logo" />
                <p class="textoculto text"><?php echo htmlspecialchars($_SESSION['nombresven']); ?></p>
            </li>
      </ul>
    </aside>
    <div class="contenedortablacliente contendoruser">
      <div class="Buscadorcliente BuscadorUser">
        <h1>Opciones de Busqueda</h1>
        <form action="javascript:void(0);" onsubmit="app.buscar()">
            <input
          type="text"
          name=""
          id="buscarven"
          placeholder="Ingrese el Dato a Buscar"
          class="buscarnombrecliente"
        />
        <button type="submit" class="btnbuscarcliente" >BUSCAR</button>
        <button type="submit" class="btnbuscarcliente" >IMPRIMIR</button>
        </form>
      </div>
      <div class="tablacli tablageneral">
        <h2>Lista de Vendedor</h2>
        <table class="clasetablacliente clasetablageneral" id="tablacliente" border="0">
          <thead class="thead">
            <tr>
              <th>ID</th>
              <th>Nombre completo</th>
              <th>Contraseña</th>
              <th>Rol de Usuario</th>
              <th>Direccion</th>
              <th>Telefono</th>
              <th>Correo Electronico</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody class="tablabody" id="tbodyven">
            
          </tbody>
          <tfoot class="">
            <tr>
              <td></td>
            </tr>
          </tfoot>
          
        </table>
      </div>
    </div>
    <script src="../assets/codevendedor.js"></script>
  </body>
</html>
