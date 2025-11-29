<?php 
    require_once "../config/connection.php";
    class producto2model extends Connection{
       
        
         public static function obtenerDatoID($id){
            try{
                $sql = "SELECT * FROM producto WHERE idproducto = :idproducto";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idproducto', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        
    }
?>