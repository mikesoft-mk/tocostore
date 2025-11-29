<?php 
    require_once "../../models/productomodel.php";
    $arrayName = array('nombreproducto' => $_POST['nombreproducto'], 'precioproducto' => $_POST['precioproducto'], 'stock' => $_POST['stock'], 'idproveedor' => $_POST['idproveedor'], 'idcategoria' => $_POST['idcategoria'] );
    echo json_encode(productomodel::guardarDato($arrayName));
?>