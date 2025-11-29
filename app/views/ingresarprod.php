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
            window.location.href = 'registrar.php';        
    </script>";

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
    <!--ICONOS EN LINEA-->
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
    <link href="/website/css/uicons-outline-rounded.css" rel='stylesheet'>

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
                <a href="ingresarvent.php" class="textoculto">Ventas</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-list-ul-square'></i> </div>
                <a class="textoculto" href="registros.php">Datos</a>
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
    <?php
    require_once "../models/producto2model.php";
    $id = isset($_GET['idproducto']) ? $_GET['idproducto'] : null;
    $producto = $id ? producto2model::obtenerDatoID($id) : null;
    ?>
    <form action="javascript:void(0);" onsubmit="app.guardar()" class="formulariocliente formulariogeneral">
        <h2 class="titulo">INGRESAR DATOS DEL PRODUCTO</h2>
        <input type="hidden" id="idproducto" class="cliente inputgeneral" value="<?php echo $producto['idproducto'] ?? ''; ?>">
        <input type="text" id="nombreproducto" placeholder="Ingrese nombre del Producto" class="cliente inputgeneral" required value="<?php echo $producto['nombreproducto'] ?? ''; ?>">
        <input type="number" id="precioproducto" placeholder="Ingrese el valor de cada producto" step="0.01" required class="cliente inputgeneral" value="<?php echo $producto['precioproducto'] ?? ''; ?>">
        <input type="number" id="stock" placeholder="Ingrese la cantidad del producto" required class="cliente inputgeneral" value="<?php echo $producto['stock'] ?? ''; ?>">
        <select id="idproveedor" name="idproveedor" class="cliente inputgeneral"></select>
        <select id="idcategoria" name="idcategoria" class="cliente inputgeneral"></select>
        <button type="submit" class="botonin boton">INGRESAR</button>
        <button type="reset" class="botonca boton">CANCELAR</button>
    </form>

        <script>
        window.onload = function() {
          cargarCategoria();
          cargarProveedor();
          
        };

        function cargarCategoria() {
          fetch("../models/obtenercat.php")
            .then(res => res.json())
            .then(data => {
              let opciones = "<option value=''>Seleccione la categoria</option>";

              data.forEach(cat => {
                opciones += `<option value="${cat.idcategoria}">${cat.nombrecategoria}</option>`;
              });

              document.getElementById("idcategoria").innerHTML = opciones;
            })
            .catch(error => console.log(error));
        }
        function cargarProveedor() {
          fetch("../models/obtenerprov.php")
            .then(res => res.json())
            .then(data => {
              let opciones = "<option value=''>Seleccione el proveedor</option>";

              data.forEach(prov => {
                opciones += `<option value="${prov.idproveedor}">${prov.nombresprov} - ${prov.tipomercancia}</option>`;
              });

              document.getElementById("idproveedor").innerHTML = opciones;
            })
            .catch(error => console.log(error));
        }
        </script>
</body>
<script src="../assets/codeprod.js"></script>

</html>