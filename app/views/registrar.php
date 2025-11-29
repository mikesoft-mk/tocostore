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
    <link rel="stylesheet" href="../../public/css/registrarvarios.css">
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
                    <p>TocoStore</p>
                </div>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-edit'  ></i> </div>
                <a href="#" class="textoculto">Registrar</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-dollar-circle'  ></i> </div>
                <a href= "ingresarvent.php" class="textoculto">Ventas</a>
            </li>
            <li class="elementosbarra">
                <div class="logor"><i class='bxr  bx-list-ul-square'  ></i> </div>
                <a class="textoculto" href="registros.php">DATOS</a>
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
    <H1>INGRESAR DATOS</H1>
    <style>
        h1 {
        text-align: center; /* Centra el texto horizontalmente */
        }
</style>
    <div class="registrarcontenedor">
        <div class="regiscli registrar">
            <a class="aregis" href="ingresarcl.php"><img class="imgregis" src="../../public/images/cliente.png" alt="NO HAY" ></a>
        </div>
        <div class="regisprod registrar">
            <a class="aregis" href="ingresarprod.php"><img class="imgregis" src="../../public/images/productos.png" alt="NO HAY"></a>
        </div>
        <div class="regispro registrar">
            <a class="aregis" href="ingresarprov.php"><img class="imgregis" src="../../public/images/proveedor.png" alt="NO HAY"></a>
        </div>
        <div class="regisuser registrar">
            <a class="aregis" href="ingresarven.php"><img class="imgregis" src="../../public/images/vendeedor.png" alt="NO HAY"></a>
        </div>
        <div class="regiscat registrar">
            <a class="aregis" href="ingresarcat.php"><img class="imgregis" src="../../public/images/categoria.png" alt="NO HAY"></a>
        </div>
    </div>
    
</body>
</html>