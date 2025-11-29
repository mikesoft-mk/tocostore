<?php 
    require_once "../../config/connection.php";
    class ventasmodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT v.idventa, v.idvendedor, ven.nombresven, v.idcliente, c.nombrescliente, v.fechaventa, v.totalventa FROM ventas v
                INNER JOIN vendedor ven ON v.idvendedor = ven.idvendedor INNER JOIN cliente c ON v.idcliente = c.idcliente WHERE idventa = (SELECT MAX(idventa) FROM ventas) ORDER BY idventa DESC";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->execute();
                $resul = $stmt->fetchAll();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }

        public static function mostrarDatostodos(){
            try{
                $sql = "SELECT v.idventa, v.idvendedor, ven.nombresven, v.idcliente, c.nombrescliente, v.fechaventa, v.totalventa FROM ventas v
                INNER JOIN vendedor ven ON v.idvendedor = ven.idvendedor INNER JOIN cliente c ON v.idcliente = c.idcliente ORDER BY idventa DESC";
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
                $sql = "SELECT * FROM ventas WHERE idventa = :idventa";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idventa', $id);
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

       public static function buscarPorFechas($fechainicio, $fechafinal) {
    try {
        $sql = "SELECT v.idventa, v.idvendedor, ven.nombresven, v.idcliente, c.nombrescliente, v.fechaventa, v.totalventa FROM ventas v 
        INNER JOIN vendedor ven ON v.idvendedor = ven.idvendedor INNER JOIN cliente c ON v.idcliente = c.idcliente WHERE v.fechaventa 
        BETWEEN :fechainicio AND :fechafinal ORDER BY idventa DESC";
        $stmt = Connection::getConnection()->prepare($sql);
        $stmt->bindParam(':fechainicio', $fechainicio);
        $stmt->bindParam(':fechafinal', $fechafinal);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return ["status" => "error", "message" => $e->getMessage()];
    }
}

    }
?>