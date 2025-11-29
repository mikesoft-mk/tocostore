<?php
require_once "../../models/productomodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(productomodel::buscarPorNombre($nombre));
?>
