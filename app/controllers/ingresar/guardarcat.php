<?php 
    require_once "../../models/catmodel.php";
    $arrayName = array('nombrecategoria' => $_POST['nombrecategoria'] );
    echo json_encode(catmodel::guardarDato($arrayName));
?>