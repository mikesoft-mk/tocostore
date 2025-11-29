<?php 
    require_once "../../models/vendedormodel.php";
    $arrayName = array('nombresven' => $_POST['nombresven'], 'passwordven' => $_POST['passwordven'],  'rol' => $_POST['rol'],'direccionven' => $_POST['direccionven'],'telefonoven' => $_POST['telefonoven'], 'correoven' => $_POST['correoven'],'idvendedor' => $_POST['idvendedor'] );
    echo json_encode(vendedormodel::actualizarDato($arrayName));