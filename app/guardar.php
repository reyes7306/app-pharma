<?php
    // Importar la conexion a la base de datos
    require_once 'conexion.php';

    // Obtenemos los datos del formulario
    // 1. Verificamos el metodo utilizado
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        // 2. Guardamos en variables los datos del formulario
        $codigo = $_POST['codigo'];
        $descripcion = $_POST['descripcion'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $serie = $_POST['serie'];
        $stockMinimo = $_POST['stockMinimo'];
        $existencias = $_POST['existencias'];
        $precio = $_POST['precio'];
        $process = $_POST['process'];
        $id = $_POST['id'];
    }

    // 3. Almacenamos o actualizamos el registro en la base de datos
    if($process == 'new') {
        $stmt = $conn->prepare("INSERT INTO activos(codigo, descripcion, marca, modelo, numero_serie, stock_minimo, existencias, precio) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssiid', $codigo, $descripcion, $marca, $modelo, $serie, $stockMinimo, $existencias, $precio);
    } else {
        $stmt = $conn->prepare("UPDATE activos SET descripcion = ?, marca = ?, modelo = ?, numero_serie = ?, stock_minimo = ?, existencias =  ?, precio = ? WHERE codigo = ?");
        $stmt->bind_param('ssssiids', $descripcion, $marca, $modelo, $serie, $stockMinimo, $existencias, $precio, $id);
    }
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        // Enviamos la respuesta
        echo json_encode(['res' => true]);
    } else
        echo json_encode(['res' => false]);

