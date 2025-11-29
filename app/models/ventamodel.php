<?php 
    require_once "../../config/connection.php";
    class ventamodel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT iddetalle, idventa, idproducto, cantidad, preciounitario, subtotal FROM detalleventa";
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
                $sql = "SELECT * FROM detalleventa WHERE iddetalle = :iddetalle";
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
                $sql = "INSERT INTO ventas(idcliente, idvendedor, fechaventa) VALUES (:idcliente, :idvendedor, :fechaventa)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcliente', $dato['idcliente']);
                $stmt->bindParam(':idvendedor', $dato['idvendedor']);
                $stmt->bindParam(':fechaventa', $dato['fechaventa']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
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

        public static function registrarVenta($dato){
            try{
                $sql = "UPDATE ventas SET idcliente= :idcliente, idvendedor= :idvendedor, fechaventa= :fechaventa, totalventa=:totalventa WHERE idventa = (SELECT MAX(idventa) FROM ventas)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idcliente', $dato['idcliente']);
                $stmt->bindParam(':idvendedor', $dato['idvendedor']);
                $stmt->bindParam(':fechaventa', $dato['fechaventa']);
                $stmt->bindParam(':totalventa', $dato['totalventa']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
    }
?>