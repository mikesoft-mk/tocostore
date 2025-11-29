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
          <a class="textoculto" href="#">Reportes</a>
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
    <div class="contenedortablacliente contendorventas">
      <div class="Buscadorcliente Buscadorventa">
        <h1 class="h1ventas">Opciones de Busqueda</h1>
        <form action="javascript:void(0);" onsubmit="app.buscarven()">
            <input type="datetime-local"
          name="fechainicio"
          id="fechainicio"
          placeholder="Fecha de Inicio"
          class="buscarnombrecliente"/>
        <input
          type="datetime-local"
          name="fechafinal"
          id="fechafinal"
          placeholder="Fecha Final"
          class="buscarnombrecliente"
        />
        <button type="submit" class="btnbuscarcliente" >BUSCAR</button><br>  
        </form>
        <form method="POST" action="reporteventa.php" target="_blank">
     <input type="datetime-local"
          name="fechaInicio"
          id="fechaInicio"
          placeholder="Fecha de Inicio"
          class="buscarnombrecliente"/>
        <input
          type="datetime-local"
          name="fechaFin"
          id="fechaFin"
          placeholder="Fecha Final"
          class="buscarnombrecliente"
        />
    <button type="submit" class="btnbuscarcliente">Generar Reporte</button>
</form>
        
      </div>
      <div class="tablacli tablageneral">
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
          <tbody class="tablabody" id="tbodyventa2">
            
          </tbody>
          <tfoot class="">
            <tr>
              <td></td>
            </tr>
          </tfoot>
          
        </table>
      </div>
    </div>
  </body>
  <script src="../assets/codeventade.js"></script>
</html>
