<?php
require_once "../../models/ventasmodel.php";

$fechainicio = $_POST['fechainicio'] ?? '';
$fechafinal = $_POST['fechafinal'] ?? '';

echo json_encode(ventasmodel::buscarPorFechas($fechainicio, $fechafinal));
?>