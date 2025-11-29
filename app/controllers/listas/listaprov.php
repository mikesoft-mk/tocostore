<?php 
   require_once "../../models/provmodel.php";
   echo json_encode(provmodel::mostrarDatos());
?>