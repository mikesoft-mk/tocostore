<?php 
session_start();
require_once "../../models/ventasmodel.php";

// Obtener datos de productos
$ventas = ventasmodel::mostrarDatos();

// Obtener rol del usuario en sesión
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;

// Devolver ambos en un solo JSON
echo json_encode(["rol" => $rol,"ventas" => $ventas]);
?>