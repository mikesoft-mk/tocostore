<?php 
    require_once "../../config/connection.php";
    class provmodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT idproveedor, nombresprov, direccionprov, telefonoven, nombrenegocio, tipomercancia FROM proveedor";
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
                $sql = "INSERT INTO proveedor(nombresprov, direccionprov, telefonoven, nombrenegocio, tipomercancia) VALUES (:nombresprov, :direccionprov, :telefonoven, :nombrenegocio, :tipomercancia)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombresprov', $dato['nombresprov']);
                $stmt->bindParam(':direccionprov', $dato['direccionprov']);
                $stmt->bindParam(':telefonoven', $dato['telefonoven']);
                $stmt->bindParam(':nombrenegocio', $dato['nombrenegocio']);
                $stmt->bindParam(':tipomercancia', $dato['tipomercancia']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE proveedor SET nombresprov= :nombresprov, direccionprov= :direccionprov, telefonoven= :telefonoven, nombrenegocio= :nombrenegocio, tipomercancia= :tipomercancia WHERE idproveedor = :idproveedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombresprov', $dato['nombresprov']);
                $stmt->bindParam(':direccionprov', $dato['direccionprov']);
                $stmt->bindParam(':telefonoven', $dato['telefonoven']);
                $stmt->bindParam(':nombrenegocio', $dato['nombrenegocio']);
                $stmt->bindParam(':tipomercancia', $dato['tipomercancia']);
                $stmt->bindParam(':idproveedor', $dato['idproveedor']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM proveedor WHERE idproveedor = :idproveedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idproveedor', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }

        public static function buscarPorNombre($nombre) {
        try {
        $sql = "SELECT idproveedor, nombresprov, direccionprov, telefonoven, nombrenegocio, tipomercancia 
                FROM proveedor 
                WHERE nombresprov LIKE :nombre";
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