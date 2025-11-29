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
    require_once "../models/vendedor2model.php";
    $id = isset($_GET['idvendedor']) ? $_GET['idvendedor'] : null;
    $vendedor = $id ? vendedor2model::obtenerDatoID($id) : null;
    ?>
    <form action="javascript:void(0);" onsubmit="app.guardar()" class="formulariocliente formulariogeneral">
        <h2 class="titulo">INGRESAR DATOS DEL VENDEDOR</h2>
        <input type="hidden" id="idvendedor" class="cliente inputgeneral" value="<?php echo $vendedor['idvendedor'] ?? ''; ?>">
        <input type="text" id="nombresven" placeholder="Ingrese nombre completo" class="cliente inputgeneral" required value="<?php echo $vendedor['nombresven'] ?? ''; ?>">
        <input type="text" id="passwordven" placeholder="Ingrese Contraseña" class="cliente inputgeneral" required value="<?php echo $vendedor['passwordven'] ?? ''; ?>">
        <select id="rol" name="rol" class="cliente inputgeneral" required >
            <option value="<?php echo $vendedor['rol'] ?? ''; ?>">Seleccionar el tipo de rol de Usuario</option>
            <option value="Administrador">Administrador</option>
            <option value="Empleado">Empleado</option>
        </select>
        <input type="text" id="direccionven" placeholder="Ingrese su Direccion" required class="cliente inputgeneral" value="<?php echo $vendedor['direccionven'] ?? ''; ?>">
        <input type="number" id="telefonoven" placeholder="Ingrese numero telefonico" required
            class="cliente inputgeneral" value="<?php echo $vendedor['telefonoven'] ?? ''; ?>">
        <input type="email" id="correoven" placeholder="Ingrese su Correo Electronico" required
            class="cliente inputgeneral" value="<?php echo $vendedor['correoven'] ?? ''; ?>">
        <button type="submit" class="botonin boton">INGRESAR</button>
        <button type="reset" class="botonca boton">CANCELAR</button>
    </form>

</body>
<script src="../assets/codevendedor.js"></script>

</html>