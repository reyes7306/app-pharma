<?php
    // 1. Realizamos la conexión a la base de datos
    require_once 'conexion.php';

    // 2. Recibimo los campos del formulario y establecemos el valor de la variable codigo
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $codigo = $_POST['id'];

        // 3. Preparamos la consulta para obtener el registro del código
        // correspondiente
        $stmt = $conn->prepare("SELECT * FROM activos WHERE codigo = ?");

        // 4. Preparamos el parametro de la consulta
        $stmt->bind_param('s', $codigo);

        // 5. Ejecutar la consulta
        $stmt->execute();

        // 6. Obtenemos los resultados y los almacenamos en variables
        // fetch_assoc() -> Devuelve un arreglo asociativo del siguiente registro
        // de resultados de una consulta
        $result = $stmt->get_result();
        $activo = $result->fetch_assoc();

        // 7. Cerrar las conexiones
        $stmt->close();
        $conn->close();

        // 8. Devolvemos el resultado en formato JSON
        echo json_encode($activo);
    } else
        echo json_encode(['res' => null]);
