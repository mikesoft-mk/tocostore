<?php 
    require_once "../../config/connection.php";
    class vendedormodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT idvendedor, nombresven, passwordven, rol, direccionven, telefonoven, correoven FROM vendedor";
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
                $sql = "INSERT INTO vendedor(nombresven, passwordven,rol, direccionven, telefonoven, correoven) VALUES (:nombresven, :passwordven, :rol, :direccionven, :telefonoven, :correoven)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombresven', $dato['nombresven']);
                $stmt->bindParam(':passwordven', $dato['passwordven']);
                $stmt->bindParam(':rol', $dato['rol']);
                $stmt->bindParam(':direccionven', $dato['direccionven']);
                $stmt->bindParam(':telefonoven', $dato['telefonoven']);
                $stmt->bindParam(':correoven', $dato['correoven']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE vendedor SET nombresven= :nombresven, passwordven= :passwordven, rol = :rol, direccionven= :direccionven, telefonoven= :telefonoven, correoven= :correoven WHERE idvendedor = :idvendedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombresven', $dato['nombresven']);
                $stmt->bindParam(':passwordven', $dato['passwordven']);
                $stmt->bindParam(':rol', $dato['rol']);
                $stmt->bindParam(':direccionven', $dato['direccionven']);
                $stmt->bindParam(':telefonoven', $dato['telefonoven']);
                $stmt->bindParam(':correoven', $dato['correoven']);
                $stmt->bindParam(':idvendedor', $dato['idvendedor']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM vendedor WHERE idvendedor = :idvendedor";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idvendedor', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Borrar los Datos " . $e->getMessage();
            }
        }

        public static function buscarPorNombre($nombre) {
        try {
        $sql = "SELECT idvendedor, nombresven, passwordven, rol, direccionven, telefonoven, correoven 
                FROM vendedor 
                WHERE nombresven LIKE :nombre";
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