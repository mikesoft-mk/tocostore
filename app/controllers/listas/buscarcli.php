<?php
require_once "../../models/clientemodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(clientemodel::buscarPorNombre($nombre));
?>
