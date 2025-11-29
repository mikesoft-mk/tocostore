<?php 
   require_once "../../models/catmodel.php";
   echo json_encode(catmodel::mostrarDatos());
?>