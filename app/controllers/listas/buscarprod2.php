<?php
require_once "../../config/connection.php";
header('Content-Type: application/json; charset=utf-8');

$term = $_POST['term'] ?? '';

try {
    // 👇 Aquí obtienes el objeto PDO
    $pdo = Connection::getConnection();

    $stmt = $pdo->prepare("SELECT idproducto, nombreproducto 
                           FROM producto 
                           WHERE nombreproducto LIKE ?");
    $stmt->execute(["%$term%"]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultados);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
