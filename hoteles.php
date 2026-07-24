<?php

require_once "conexion.php";

$sql = "SELECT * FROM hotel ORDER BY id_hotel ASC";
$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de hoteles</title>

    <link rel="stylesheet" href="styles.css">

    <script>

        function validarHotel() {

            let nombre = document.getElementById("nombre").value.trim();
            let ubicacion = document.getElementById("ubicacion").value.trim();
            let habitaciones =
                document.getElementById("habitaciones").value;
            let tarifa = document.getElementById("tarifa").value;

            if (
                nombre === "" ||
                ubicacion === "" ||
                habitaciones === "" ||
                tarifa === ""
            ) {

                alert("Por favor, completa todos los campos.");

                return false;
            }

            if (Number(habitaciones) <= 0) {

                alert(
                    "Las habitaciones disponibles deben ser mayores que cero."
                );

                return false;
            }

            if (Number(tarifa) <= 0) {

                alert("La tarifa por noche debe ser mayor que cero.");

                return false;
            }

            return true;
        }

    </script>

</head>

<body>

<div class="contenedor">

    <h1>Registro de hoteles</h1>

    <p>
        Ingresa la información de los hoteles disponibles
        en la agencia de viajes.
    </p>

    <form
        action="guardar_hotel.php"
        method="post"
        onsubmit="return validarHotel()"
    >

        <label for="nombre">Nombre del hotel:</label>

        <input
            type="text"
            id="nombre"
            name="nombre"
            maxlength="100"
            required
        >

        <label for="ubicacion">Ubicación:</label>

        <input
            type="text"
            id="ubicacion"
            name="ubicacion"
            maxlength="100"
            required
        >

        <label for="habitaciones">
            Habitaciones disponibles:
        </label>

        <input
            type="number"
            id="habitaciones"
            name="habitaciones"
            min="1"
            required
        >

        <label for="tarifa">Tarifa por noche:</label>

        <input
            type="number"
            id="tarifa"
            name="tarifa"
            min="1"
            step="0.01"
            required
        >

        <button type="submit">
            Guardar hotel
        </button>

    </form>

    <h2>Hoteles registrados</h2>

    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Ubicación</th>
                    <th>Habitaciones disponibles</th>
                    <th>Tarifa por noche</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($hotel = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo $hotel["id_hotel"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($hotel["nombre"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $hotel["ubicacion"]
                            ); ?>
                        </td>

                        <td>
                            <?php echo $hotel[
                                "habitaciones_disponibles"
                            ]; ?>
                        </td>

                        <td>
                            $<?php echo number_format(
                                $hotel["tarifa_noche"],
                                0,
                                ",",
                                "."
                            ); ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>No existen hoteles registrados.</p>

    <?php endif; ?>

    <p>
        <a href="index.php">Volver a la página principal</a>
    </p>

</div>

</body>

</html>