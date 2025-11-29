<?php 
    require_once "../../models/clientemodel.php";
    $arrayName = array('nombrescliente' => $_POST['nombrescliente'], 'telefonocliente' => $_POST['telefonocliente'], 'direccioncliente' => $_POST['direccioncliente'], 'idcliente' => $_POST['idcliente'] );
    echo json_encode(clientemodel::actualizarDato($arrayName));