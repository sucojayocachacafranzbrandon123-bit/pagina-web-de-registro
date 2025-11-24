<?php
    $servername = "localhost";
    $username = "tu_usuario";
    $password = "tu_contraseña";
    $dbname = "tu_base_de_datos";

    // Crear conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar conexión
    if ($conn->connect_error) {
        die("La conexión falló: " . $conn->connect_error);
    }

    if (isset($_POST["submit"]) && !empty($_FILES["imagen"])) {
        $target_file = basename($_FILES["imagen"]["name"]); // Nombre del archivo subido
        $image_tmp_name = $_FILES["imagen"]["tmp_name"];   // Ruta temporal del archivo
        $image_name = $_FILES["imagen"]["name"];          // Nombre original del archivo

        // Leer el contenido del archivo de imagen
        $image_data = addslashes(file_get_contents($image_tmp_name));

        // Preparar la consulta SQL
        $sql = "INSERT INTO imagenes (nombre_imagen, datos_imagen) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);

        // Bindear los parámetros y ejecutar la consulta
        $stmt->bind_param("sb", $image_name, $image_data); // 's' para string, 'b' para blob

        if ($stmt->execute()) {
            echo "La imagen se ha guardado correctamente.";
        } else {
            echo "Error al guardar la imagen: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
    ?>