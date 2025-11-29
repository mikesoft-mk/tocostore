<?php
session_start();

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "tiendatoco");

// Verificar si hubo error de conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$idvendedor = $_POST['idvendedor'];
$passwordven = $_POST['passwordven'];

// Consulta preparada para mayor seguridad
$stmt = $conn->prepare("SELECT idvendedor, passwordven, rol, nombresven FROM vendedor WHERE idvendedor=? AND passwordven=?");
$stmt->bind_param("ss", $idvendedor, $passwordven);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Guardar datos en sesión
    $_SESSION['idvendedor'] = $user['idvendedor'];
    $_SESSION['rol'] = $user['rol']; // admin, editor, user
    $_SESSION['nombresven'] = $user['nombresven'];

    // Redirigir al panel principal
    header("Location: vprincipal.php");
    exit();
} else {
    echo "Usuario o contraseña incorrectos";
}
?>