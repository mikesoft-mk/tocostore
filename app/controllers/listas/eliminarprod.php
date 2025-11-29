<?php 
    require_once "../../models/productomodel.php";
    echo json_encode(productomodel::eliminarDato($_POST['idproducto']));