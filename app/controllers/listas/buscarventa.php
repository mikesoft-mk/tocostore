<?php
require_once "../../models/ventasmodel.php";

$fechaInicio = $_POST['fechainicio'] ?? '';
$fechaFin = $_POST['fechafinal'] ?? '';

echo json_encode(ventasmodel::buscarPorFechas($fechaInicio, $fechaFin));
?>