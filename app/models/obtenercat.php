<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");

$sql = $pdo->query("SELECT idcategoria, nombrecategoria FROM categoria");
$categoria = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($categoria);

