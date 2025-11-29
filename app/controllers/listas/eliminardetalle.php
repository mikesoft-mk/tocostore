<?php 
    require_once "../../models/detallemodel.php";
    echo json_encode(detallemodel::eliminarDato($_POST['iddetalle']));