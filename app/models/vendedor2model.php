<?php 
    require_once "../config/connection.php";
    class vendedor2model extends Connection{

         public static function obtenerDatoID($id){
            try{
                $sql = "SELECT * FROM vendedor WHERE idvendedor = :idvendedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idvendedor', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }


    }
?>