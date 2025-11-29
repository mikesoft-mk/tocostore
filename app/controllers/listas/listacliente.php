
<?php 
session_start();
require_once "../../models/clientemodel.php";

// Obtener datos de clientes
$clientes = clientemodel::mostrarDatos();

// Obtener rol del usuario en sesión
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;

// Devolver ambos en un solo JSON
echo json_encode(["rol" => $rol,"clientes" => $clientes]);
?>