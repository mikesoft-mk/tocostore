<?php 
    require_once "../../models/provmodel.php";
    echo json_encode(provmodel::eliminarDato($_POST['idproveedor']));