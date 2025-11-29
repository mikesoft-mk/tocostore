<?php 
    require_once "../models/personaModel.php";
    $arrayName = array('nombres' => $_POST['nombres'], 'email' => $_POST['email'], 'edad' => $_POST['edad'] );
    echo json_encode(personaModel::guardarDato($arrayName));
?>