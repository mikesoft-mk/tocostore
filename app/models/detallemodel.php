<?php 
    require_once "../../config/connection.php";
    class detallemodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT d.iddetalle, d.idventa, d.idproducto, p.nombreproducto, d.cantidad, d.preciounitario, d.subtotal FROM detalleventa d INNER JOIN producto p ON d.idproducto = p.idproducto ORDER BY iddetalle DESC";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->execute();
                $resul = $stmt->fetchAll();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        public static function mostrarDatospoco(){
            try{
                $sql = "SELECT d.iddetalle, d.idventa, d.idproducto, p.nombreproducto, d.cantidad, d.preciounitario, d.subtotal FROM detalleventa d INNER JOIN producto p ON d.idproducto = p.idproducto  WHERE idventa = (SELECT MAX(idventa) FROM detalleventa) ORDER BY iddetalle DESC";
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
                $sql = "SELECT iddetalle, idventa, idproducto, cantidad, preciounitario FROM detalleventa WHERE iddetalle = :iddetalle";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':iddetalle', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        public static function guardarDato($dato){
            try{
                $sql = "INSERT INTO detalleventa(idventa, idproducto, cantidad, preciounitario, subtotal) VALUES (:idventa, :idproducto, :cantidad, :preciounitario, :cantidad*:preciounitario)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idventa', $dato['idventa']);
                $stmt->bindParam(':idproducto', $dato['idproducto']);
                $stmt->bindParam(':cantidad', $dato['cantidad']);
                 $stmt->bindParam(':preciounitario', $dato['preciounitario']);
                  $stmt->bindParam(':subtotal', $dato['subtotal']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al sGuardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE detalleventa SET idventa= :idventa, idproducto= :idproducto, cantidad= :cantidad, preciounitario=:preciounitario, subtotal=:cantidad*:preciounitario WHERE iddetalle = :iddetalle";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idventa', $dato['idventa']);
                $stmt->bindParam(':idproducto', $dato['idproducto']);
                $stmt->bindParam(':cantidad', $dato['cantidad']);
                $stmt->bindParam(':preciounitario', $dato['preciounitario']);
                $stmt->bindParam(':subtotal', $dato['subtotal']);
                $stmt->bindParam(':iddetalle', $dato['iddetalle']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM detalleventa WHERE iddetalle = :iddetalle";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':iddetalle', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }

        public static function buscarPorNombre($nombre) {
        try {
        $sql = "SELECT d.iddetalle, d.idventa, d.idproducto, p.nombreproducto, d.cantidad, d.preciounitario, d.subtotal 
                FROM detalleventa d INNER JOIN producto p ON d.idproducto = p.idproducto
                WHERE p.nombreproducto LIKE :nombre";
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