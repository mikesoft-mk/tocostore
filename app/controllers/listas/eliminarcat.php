<?php 
    require_once "../../models/catmodel.php";
    echo json_encode(catmodel::eliminarDato($_POST['idcategoria']));