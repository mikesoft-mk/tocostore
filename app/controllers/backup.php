<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $fecha = date("Y-m-d_H-i-s");
    $backupDir = "C:\Users\migue\Documentos\Datos Recuperados Tienda";
    $backupFile = $backupDir . "/tiendatoco_$fecha.sql";

    exec("C:/xampp/mysql/bin/mysqldump -u root tiendatoco > \"$backupFile\"");

    echo json_encode([
        "success" => true,
        "file" => $backupFile
    ]);
} catch(Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>
