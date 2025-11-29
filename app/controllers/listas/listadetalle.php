<?php 
session_start();
require_once "../../models/detallemodel.php";

// Obtener datos de productos
$detalleventa = detallemodel::mostrarDatospoco();

// Obtener rol del usuario en sesión
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;

// Devolver ambos en un solo JSON
echo json_encode(["rol" => $rol,"detalleventa" => $detalleventa]);
?>