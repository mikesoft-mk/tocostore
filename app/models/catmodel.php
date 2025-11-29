<?php 
    require_once "../../config/connection.php";
    class catmodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT idcategoria, nombrecategoria FROM categoria";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->execute();
                $resul = $stmt->fetchAll();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        
         public static function obtenerDatoID($id){
            try{
                $sql = "SELECT * FROM cliente WHERE idcliente = :idcliente";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcliente', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        public static function guardarDato($dato){
            try{
                $sql = "INSERT INTO categoria(nombrecategoria) VALUES (:nombrecategoria)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombrecategoria', $dato['nombrecategoria']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE categoria SET nombrecategoria= :nombrecategoria, idcategoria=:idcategoria WHERE idcategoria = :idcategoria";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombrecategoria', $dato['nombrecategoria']);
                $stmt->bindParam(':idcategoria', $dato['idcategoria']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM categoria WHERE idcategoria = :idcategoria";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcategoria', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }

        public static function buscarPorNombre($nombre) {
        try {
        $sql = "SELECT idcategoria, nombrecategoria FROM categoria 
                WHERE nombrecategoria LIKE :nombre";
        $stmt = Connection::getConnection()->prepare($sql);
        $like = "%".$nombre."%"; // busca coincidencias parciales
        $stmt->bindParam(':nombre', $like, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
        return ["status" => "error", "message" => $e->getMessage()];
        }
        }


    }
?>