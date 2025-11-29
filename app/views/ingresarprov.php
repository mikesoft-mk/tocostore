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
                <div class="logor"><i class='bxr  bx-edit'  ></i> </div>
                <a href="registrar.php" class="textoculto">Registrar</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-dollar-circle'  ></i> </div>
                <a href= "ingresarvent.php" class="textoculto">Ventas</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-list-ul-square'  ></i> </div>
                <a class="textoculto" href="registros.php">Datos</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-form'  ></i> </div>
                <a class="textoculto" href="datosventa.php">Reportes</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-form'  ></i> </div>
                <a href="salir.php" class="textoculto">Cerrar Sesion</a>
            </li>
            <li class="elementosbarra usuario">
                <img src="../../public/images/usuario-100.png" alt="" class="logo">
                <p class="textoculto text"><?php echo htmlspecialchars($_SESSION['nombresven']); ?></p>
            </li>
        </ul>
    </aside>
    <?php
    require_once "../models/prov2model.php";
    $id = isset($_GET['idproveedor']) ? $_GET['idproveedor'] : null;
    $proveedor = $id ? prov2model::obtenerDatoID($id) : null;
    ?>
        <form action="javascript:void(0);" onsubmit="app.guardar()" class="formulariocliente formulariogeneral">
            <h2 class="titulo">INGRESAR DATOS DEL PROVEEDOR</h2>
            <input type="hidden" id="idproveedor" class="cliente inputgeneral"  value="<?php echo $proveedor['idproveedor'] ?? ''; ?>">
            <input type="text" id="nombresprov" placeholder="Ingrese nombre completo" class="cliente inputgeneral" required value="<?php echo $proveedor['nombresprov'] ?? ''; ?>">
            <input type="text" id="direccionprov" placeholder="Ingrese la direccion" class="cliente inputgeneral" required value="<?php echo $proveedor['direccionprov'] ?? ''; ?>">            
            <input type="number" id="telefonoven" placeholder="Ingrese numero telefonico" required class="cliente inputgeneral" value="<?php echo $proveedor['telefonoven'] ?? ''; ?>">
            <input type="text" id="nombrenegocio" placeholder="Ingrese el nombre del Negocio" required class="cliente inputgeneral" value="<?php echo $proveedor['nombrenegocio'] ?? ''; ?>">
            <input type="text" id="tipomercancia" placeholder="Ingrese el tipo de Mercancia" required class="cliente inputgeneral" value="<?php echo $proveedor['tipomercancia'] ?? ''; ?>">
            <button type="submit" class="botonin boton">INGRESAR</button>
            <button type="reset" class="botonca boton">CANCELAR</button>
        </form>
    
</body>
<script src="../assets/codeprov.js"></script>
</html>