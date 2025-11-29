<?php
$pdo = new PDO("mysql:host=localhost;dbname=tiendatoco", "root", "");

$id = $_POST['idproducto'];

$sql = $pdo->prepare("SELECT precioproducto FROM producto WHERE idproducto = ?");
$sql->execute([$id]);

$precio = $sql->fetch(PDO::FETCH_ASSOC);

echo json_encode($precio);
?>
