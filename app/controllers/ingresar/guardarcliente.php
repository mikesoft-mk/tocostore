<?php 
    require_once "../../models/clientemodel.php";
    $arrayName = array('nombrescliente' => $_POST['nombrescliente'], 'telefonocliente' => $_POST['telefonocliente'], 'direccioncliente' => $_POST['direccioncliente'] );
    echo json_encode(clientemodel::guardarDato($arrayName));
?>