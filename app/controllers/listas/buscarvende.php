<?php
require_once "../../models/vendedormodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(vendedormodel::buscarPorNombre($nombre));
?>
