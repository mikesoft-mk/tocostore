<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");

$sql = $pdo->query("SELECT idproveedor, nombresprov, tipomercancia FROM  proveedor");
$proveedor = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($proveedor);

