<?php 
   require_once "../../models/vendedormodel.php";
   echo json_encode(vendedormodel::mostrarDatos());
?>