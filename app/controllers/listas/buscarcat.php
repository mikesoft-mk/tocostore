<?php
require_once "../../models/catmodel.php";

$nombre = $_POST['nombre'] ?? '';
echo json_encode(catmodel::buscarPorNombre($nombre));
?>
