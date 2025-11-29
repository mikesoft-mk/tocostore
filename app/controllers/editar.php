<?php 
    require_once "../models/personaModel.php";
    echo json_encode(personaModel::obtenerDatoID($_POST['id']));