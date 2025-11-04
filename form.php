<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registro de Usuarios</title>
    </head>
    <body>
        <header class="header-principal">
            <h1 class="titulo-principal">Registro de Usuario</h1>
        </header>

        <main class="contenedor-principal">
            <h2 class="titulo-seccion">Formulario de Registro</h2>

            <form method="POST" action="insertar.php">
                Nombre: <br>
                <input type="text" name="nombre" required><br><br>

                Correo electrónico: <br>
                <input type="email" name="correo" required><br><br>

                Selecciona tus intereses:<br>
                <input type="checkbox" name="intereses[]" value="Cine"> Cine<br>
                <input type="checkbox" name="intereses[]" value="Música"> Música<br>
                <input type="checkbox" name="intereses[]" value="Deportes"> Deportes<br>
                <input type="checkbox" name="intereses[]" value="Viajes"> Viajes<br><br>

                Selecciona tu ciudad:<br>
                <select name="ciudad" required>
                    <option value="">Selecciona...</option>
                    <?php
                        // Obtener las ciudades de la base de datos
                        require 'config.php';

                        $conn = new mysqli($servidor, $usuario, $password, $bbdd);

                        if ($conn->connect_error) {
                            die("Conexión fallida: " . $conn->connect_error);
                        }

                        $sql_ciudades = "SELECT idCiudad, ciudad FROM Ciudad";
                        $result_ciudades = $conn->query($sql_ciudades);

                        if ($result_ciudades->num_rows > 0) {
                            while($row = $result_ciudades->fetch_assoc()) {
                                echo "<option value='" . $row["idCiudad"] . "'>" . $row["ciudad"] . "</option>";
                            }
                        } else {
                            echo "<option value=''>No hay ciudades disponibles</option>";
                        }

                        $conn->close();
                    ?>
                </select><br><br>

                <input type="submit" value="Registrar">
                <input type="reset" value="Limpiar">
            </form>
        </main>
    </body>
</html>