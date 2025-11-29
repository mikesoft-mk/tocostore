<?php 
    require_once "../../models/ventamodel.php";
    $arrayName = array('idcliente' => $_POST['idcliente'], 'idvendedor' => $_POST['idvendedor'],'fechaventa' => $_POST['fechaventa'], 'idventa' => $_POST['idventa'] );
    echo json_encode(ventamodel::guardarDato($arrayName));
?>