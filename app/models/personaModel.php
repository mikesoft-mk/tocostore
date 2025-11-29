<?php 
    require_once "../config/connection.php";
    class personaModel extends Connection{
        public static function mostrarDatos(){
            try{
                $sql = "SELECT * FROM persona";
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
                $sql = "SELECT * FROM persona WHERE id = :id";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                $resul = $stmt->fetch();
                return $resul;
            } catch(PDOException $e){
                echo "Erro al Mostrar los Datos" . $e->getMessage();
            }
        }
        public static function guardarDato($dato){
            try{
                $sql = "INSERT INTO persona(nombres, email, edad) VALUES (:nombres, :email, :edad)";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombres', $dato['nombres']);
                $stmt->bindParam(':email', $dato['email']);
                $stmt->bindParam(':edad', $dato['edad']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Guardar los Datos " . $e->getMessage();
            }
        }
        public static function actualizarDato($dato){
            try{
                $sql = "UPDATE persona SET nombres= :nombres, email= :email, edad= :edad WHERE id = :id";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':nombres', $dato['nombres']);
                $stmt->bindParam(':email', $dato['email']);
                $stmt->bindParam(':edad', $dato['edad']);
                $stmt->bindParam(':id', $dato['id']);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Actualizar los Datos " . $e->getMessage();
            }
        }
        public static function eliminarDato($id){
            try{
                $sql = "DELETE FROM persona WHERE id = :id";
                $stmt = Connection::getConnection()->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                return true;
            } catch(PDOException $e){
                echo "Erro al Eliminar los Datos " . $e->getMessage();
            }
        }
    }
?>