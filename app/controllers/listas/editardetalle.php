<?php 
    require_once "../../models/detallemodel.php";
    echo json_encode(detallemodel::obtenerDatoID($_POST['iddetalle']));