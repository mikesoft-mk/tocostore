<?php 
    require_once "../../models/provmodel.php";
    $arrayName = array('nombresprov' => $_POST['nombresprov'], 'direccionprov' => $_POST['direccionprov'], 'telefonoven' => $_POST['telefonoven'], 'nombrenegocio' => $_POST['nombrenegocio'], 'tipomercancia' => $_POST['tipomercancia'],'idproveedor' => $_POST['idproveedor'] );
    echo json_encode(provmodel::actualizarDato($arrayName));