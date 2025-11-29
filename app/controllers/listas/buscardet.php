<?php
require_once "../../models/detallemodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(detallemodel::buscarPorNombre($nombre));
?>
