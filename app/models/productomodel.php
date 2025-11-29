<?php 
    require_once "../../config/connection.php";
    class productomodel extends Connection{
        public static function mostrarDatos(){
            try{
                //SELECT p.idproducto, p.nombreproducto, pr.nombresprov, pr.telefonoven, c.nombrecategoria FROM producto p
//INNER JOIN proveedor pr ON p.idproveedor = pr.idproveedor
//INNER JOIN categoria c ON p.idcategoria = c.idcategoria;
                $sql = "SELECT p.idproducto, p.nombreproducto, p.precioproducto, p.stock, p.idproveedor, pr.nombresprov, p.idcategoria, c.nombrecategoria FROM producto p
                INNER JOIN proveedor pr ON p.idproveedor = pr.idproveedor INNER JOIN categoria c ON p.idcategoria = c.idcategoria";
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
                $sql = "INSERT INTO producto(nombreproducto, precioproducto, stock, idproveedor, idcategoria) VALUES (:nombreproducto, :precioproducto, :stock, :idproveedor, :idcategoria)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombreproducto', $dato['nombreproducto']);
                $stmt->bindParam(':precioproducto', $dato['precioproducto']);
                $stmt->bindParam(':stock', $dato['stock']);
                $stmt->bindParam(':idproveedor', $dato['idproveedor']);
                $stmt->bindParam(':idcategoria', $dato['idcategoria']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE producto SET nombreproducto= :nombreproducto, precioproducto= :precioproducto, stock= :stock, idproveedor= :idproveedor, idcategoria= :idcategoria WHERE idproducto = :idproducto";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombreproducto', $dato['nombreproducto']);
                $stmt->bindParam(':precioproducto', $dato['precioproducto']);
                $stmt->bindParam(':stock', $dato['stock']);
                $stmt->bindParam(':idproveedor', $dato['idproveedor']);
                $stmt->bindParam(':idcategoria', $dato['idcategoria']);
                $stmt->bindParam(':idproducto', $dato['idproducto']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM producto WHERE idproducto = :idproducto";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':idproducto', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }

        public static function obtenerStock($idproducto){
        try{
            $sql = "SELECT stock FROM producto WHERE idproducto = :idproducto";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':idproducto', $idproducto);
            $stmt->execute();
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ? $res['stock'] : 0;
        } catch(PDOException $e){
            echo "Error al obtener stock: " . $e->getMessage();
            return 0;
        }
    }

        public static function restarStock($idproducto, $cantidad){
        try{
            $sql = "UPDATE producto SET stock = stock - :cantidad WHERE idproducto = :idproducto";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':cantidad', $cantidad);
            $stmt->bindParam(':idproducto', $idproducto);
            $stmt->execute();
            return true;
        } catch(PDOException $e){
            echo "Error al actualizar stock: " . $e->getMessage();
            return false;
        }
    }

    public static function sumarStock($idproducto, $cantidad){
        try{
            $sql = "UPDATE producto SET stock = stock + :cantidad WHERE idproducto = :idproducto";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':cantidad', $cantidad);
            $stmt->bindParam(':idproducto', $idproducto);
            $stmt->execute();
            return true;
        } catch(PDOException $e){
            echo "Error al actualizar stock: " . $e->getMessage();
            return false;
        }
    }

    public static function buscarPorNombre($nombre) {
    try {
        $sql = $sql = "SELECT p.idproducto, p.nombreproducto, p.precioproducto, p.stock, p.idproveedor, pr.nombresprov, p.idcategoria, c.nombrecategoria FROM producto p
                INNER JOIN proveedor pr ON p.idproveedor = pr.idproveedor INNER JOIN categoria c ON p.idcategoria = c.idcategoria WHERE nombreproducto LIKE :nombre";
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