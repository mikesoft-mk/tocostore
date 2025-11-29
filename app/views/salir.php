<?php
session_start();
session_unset();   // Elimina todas las variables de sesión
session_destroy(); // Destruye la sesión

// Generar backup al cerrar sesión
$fecha = date("Y-m-d_H-i-s");
$backupDir = "C:\Users\migue\Documentos\Datos Recuperados Tienda";

// Backup de la base de datos
$backupFile = $backupDir . "/tiendatoco_$fecha.sql";
exec("C:/xampp/mysql/bin/mysqldump -u root tiendatoco > \"$backupFile\"");

// Opcional: copiar carpeta del proyecto
$projectSource = "C:/xampp/htdocs/PROYECTOAAA";
$projectBackup = $backupDir . "/PROYECTOAAA_$fecha";
exec("xcopy \"$projectSource\" \"$projectBackup\" /E /I /Y");

header("Location: login.php"); // Redirige al login
exit();
?>
