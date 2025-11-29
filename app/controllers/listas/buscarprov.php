<?php
require_once "../../models/provmodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(provmodel::buscarPorNombre($nombre));
?>
