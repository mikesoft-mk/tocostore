<?php 
    require_once "../../models/detallemodel.php";
    $arrayName = array('idventa' => $_POST['idventa'], 'idproducto' => $_POST['idproducto'], 'cantidad' => $_POST['cantidad'], 'preciounitario' => $_POST['preciounitario'], 'iddetalle' => $_POST['iddetalle'] );
    echo json_encode(detallemodel::actualizarDato($arrayName));