<?php 
    require_once "../../models/clientemodel.php";
    echo json_encode(clientemodel::eliminarDato($_POST['idcliente']));