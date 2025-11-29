<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");

$sql = $pdo->query("SELECT idcliente, nombrescliente FROM cliente");
$cliente = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($cliente);

