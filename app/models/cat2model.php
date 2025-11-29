<?php 
    require_once "../config/connection.php";
    class cat2model extends Connection{
  
        
         public static function obtenerDatoID($id){
            try{
                $sql = "SELECT * FROM categoria WHERE idcategoria = :idcategoria";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcategoria', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
     
 
    
    }
?>