<?php 
    require_once "../config/connection.php";
    class prov2model extends Connection{

         public static function obtenerDatoID($id){
            try{
                $sql = "SELECT * FROM proveedor WHERE idproveedor = :idproveedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idproveedor', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
 
    }
?>