<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");
$nombre = $_GET['nombre'] ?? '';

$sql = $pdo->prepare("SELECT idvendedor FROM vendedor WHERE nombresven = ?");
$sql->execute([$nombre]);
$vendedor = $sql->fetch(PDO::FETCH_ASSOC);

echo json_encode($vendedor);