<?php
    require 'config.php';

    $conn = new mysqli($servidor, $usuario, $password, $bbdd);

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Crear tabla formularioContacto
    $sql = "CREATE TABLE IF NOT EXISTS formularioContacto (
        idFC int PRIMARY KEY AUTO_INCREMENT,
        tipo varchar(30) NOT NULL
    )";

    if ($conn->query($sql)===TRUE)
    {
        echo "Tabla formularioContacto creada correctamente.<br>";
    }
    else{
        echo "Error al crear la tabla: " . $conn->error;
    }

    // Crear tabla Ciudad
    $sql = "CREATE TABLE IF NOT EXISTS Ciudad (
        idCiudad int PRIMARY KEY AUTO_INCREMENT,
        ciudad varchar(50) NOT NULL
    )";

    if ($conn->query($sql)===TRUE) {
        echo "Tabla Ciudad creada correctamente.<br>";
    } else {
        echo "Error al crear la tabla Ciudad: " . $conn->error;
    }

    // Crear tabla Cliente
    $sql = "CREATE TABLE IF NOT EXISTS Cliente (
        idCliente int PRIMARY KEY AUTO_INCREMENT,
        nombre varchar(50) NOT NULL,
        correo varchar(50) NOT NULL UNIQUE,
        idCiudad int,
        FOREIGN KEY (idCiudad) REFERENCES Ciudad(idCiudad)
    )";

    if ($conn->query($sql)===TRUE) {
        echo "Tabla Cliente creada correctamente.<br>";
    } else {
        echo "Error al crear la tabla Cliente: " . $conn->error;
    }

    // Crear tabla Usuario_Contacto
    $sql = "CREATE TABLE IF NOT EXISTS Usuario_Contacto (
        idUsuario int,
        idFC int,
        PRIMARY KEY (idUsuario, idFC),
        FOREIGN KEY (idUsuario) REFERENCES Cliente(idCliente),
        FOREIGN KEY (idFC) REFERENCES formularioContacto(idFC)
    )";

    if ($conn->query($sql)===TRUE) {
        echo "Tabla Usuario_Contacto creada correctamente.<br>";
    } else {
        echo "Error al crear la tabla Usuario_Contacto: " . $conn->error;
    }

    //Recoger los datos del formulario
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    // Verifica si el campo 'ciudad' está definido antes de usarlo
    if (isset($_POST['ciudad']) && !empty($_POST['ciudad'])) {
        $idCiudad = $_POST["ciudad"];
    } else {
        echo "<p>Error: No se ha seleccionado una ciudad.</p>";
        exit; // Detiene la ejecución si no hay ciudad
    }

    $intereses = $_POST["intereses"];

    // Verificar si se seleccionaron intereses
    if (isset($_POST['intereses']) && !empty($_POST['intereses'])) {
        // Iterar sobre el array de intereses
        foreach ($_POST['intereses'] as $interes) {
            // Insertar cada interés en la tabla formularioContacto
            $sql_interes = "INSERT INTO formularioContacto (idFC, tipo) VALUES (NULL, '$interes')";
            if (mysqli_query($conn, $sql_interes)) {
                echo "Interés '$interes' guardado correctamente.<br>";
            } else {
                echo "No se ha seleccionado ningún interés.";
            }
        }
    }

    //Verifican si no están vacíos y luego hace la consulta sql
    if (!empty($nombre) && !empty($correo) && isset($idCiudad)) {
        $sql = "INSERT INTO Cliente (nombre, correo, idCiudad) VALUES ('$nombre', '$correo', '$idCiudad')";

        if (mysqli_query($conn, $sql)) {
            echo "<h2>Registro exitoso</h2>";
            echo "<p>Nombre: $nombre<br>Correo: $correo<br>Ciudad: " . $idCiudad;
            echo '<a href="form.php"><br>Volver al formulario</a>';
        } else {
            echo "Error al insertar: " . mysqli_error($conn);
        }
    }

    $conn->close();
?>