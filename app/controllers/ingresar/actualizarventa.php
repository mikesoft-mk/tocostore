<?php 
    require_once "../../models/ventamodel.php";
    $arrayName = array('idcliente' => $_POST['idcliente'], 'idvendedor' => $_POST['idvendedor'], 'fechaventa' => $_POST['fechaventa'], 'totalventa' => $_POST['totalventa'] );
    echo json_encode(ventamodel::registrarVenta($arrayName));