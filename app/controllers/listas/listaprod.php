<?php 
session_start();
require_once "../../models/productomodel.php";

// Obtener datos de productos
$producto = productomodel::mostrarDatos();

// Obtener rol del usuario en sesión
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;

// Devolver ambos en un solo JSON
echo json_encode(["rol" => $rol,"producto" => $producto]);
?>