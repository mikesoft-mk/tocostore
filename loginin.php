<?php
session_start();

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "tiendatoco");

$idvendedor = $_POST['idvendedor'];
$passwordven = $_POST['passwordven'];

// Consulta
$sql = "SELECT idvendedor, passwordven FROM vendedor WHERE idvendedor='$idvendedor' AND passwordven='$passwordven'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['idvendedor'] = $user['idvendedor'];
   // $_SESSION['role'] = $user['role']; // admin, editor, user
    header("Location: ./app/views/vprincipal.php");
} else {
    echo "Usuario o contraseña incorrectos";
}
?>
