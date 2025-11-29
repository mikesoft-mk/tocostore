<?php 
    require_once "../../models/ventasmodel.php";
    echo json_encode(ventasmodel::obtenerDatoID($_POST['idventa']));