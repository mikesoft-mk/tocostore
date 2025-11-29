<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");

$sql = $pdo->query("SELECT idproducto, nombreproducto  FROM producto");
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($productos);
