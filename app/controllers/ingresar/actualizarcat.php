<?php 
    require_once "../../models/catmodel.php";
    $arrayName = array('nombrecategoria' => $_POST['nombrecategoria'], 'idcategoria' => $_POST['idcategoria'] );
    echo json_encode(catmodel::actualizarDato($arrayName));