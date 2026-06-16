<?php
    require_once 'conexion.php';

    $datos = $_POST['dato'];
    if(isset($_POST['id']))
        $id = $_POST['id'];

    switch($datos) {
        case 'categorias':
            $stmt = $conn->prepare('SELECT * FROM categorias');
            break;
        case 'medicamentos':
            if(isset($id))
                $stmt = $conn->prepare("SELECT * FROM medicamentos WHERE idCategoria = $id");
            else
                $stmt = $conn->prepare("SELECT * FROM medicamentos");
            break;
        case 'lotes':
            if(isset($id))
                $stmt = $conn->prepare("SELECT * FROM lotes WHERE codigo = '$id'");
            else
                $stmt = $conn->prepare("SELECT * FROM lotes");
            break;
    }

    $stmt->execute();
    $results = $stmt->get_result();

    $res = [];
    foreach($results as $row)
        $res[] = $row;

    echo json_encode($res);