<?php
require_once "../../models/productomodel.php";
$idproducto = $_POST['idproducto'];
$stock = productomodel::obtenerStock($idproducto); // método que devuelve stock actual
echo json_encode(['stock' => $stock]);
