<?php 
    require_once "../../config/connection.php";
    class clientemodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT idcliente, nombrescliente, telefonocliente, direccioncliente FROM cliente";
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
                $sql = "INSERT INTO cliente(nombrescliente, telefonocliente, direccioncliente) VALUES (:nombrescliente, :telefonocliente, :direccioncliente)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombrescliente', $dato['nombrescliente']);
                $stmt->bindParam(':telefonocliente', $dato['telefonocliente']);
                $stmt->bindParam(':direccioncliente', $dato['direccioncliente']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE cliente SET nombrescliente= :nombrescliente, telefonocliente= :telefonocliente, direccioncliente= :direccioncliente WHERE idcliente = :idcliente";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombrescliente', $dato['nombrescliente']);
                $stmt->bindParam(':telefonocliente', $dato['telefonocliente']);
                $stmt->bindParam(':direccioncliente', $dato['direccioncliente']);
                $stmt->bindParam(':idcliente', $dato['idcliente']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM cliente WHERE idcliente = :idcliente";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcliente', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }

        public static function buscarPorNombre($nombre) {
        try {
        $sql = "SELECT idcliente, nombrescliente, telefonocliente, direccioncliente 
                FROM cliente 
                WHERE nombrescliente LIKE :nombre";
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