<?php
require_once "../../models/productomodel.php";

$idproducto = $_POST['idproducto'];
$cantidad = $_POST['cantidad'];

$result = productomodel::sumarStock($idproducto, $cantidad);

echo json_encode(['success' => $result]);
?>
