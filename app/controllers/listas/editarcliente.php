<?php 
    require_once "../../models/clientemodel.php";
    echo json_encode(clientemodel::obtenerDatoID($_POST['idcliente']));