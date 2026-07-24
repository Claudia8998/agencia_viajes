<?php

require_once "conexion.php";

$sql = "SELECT * FROM vuelo ORDER BY id_vuelo ASC";
$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de vuelos</title>

    <link rel="stylesheet" href="styles.css">

    <script>

        function validarVuelo() {

            let origen = document.getElementById("origen").value.trim();
            let destino = document.getElementById("destino").value.trim();
            let fecha = document.getElementById("fecha").value;
            let plazas = document.getElementById("plazas").value;
            let precio = document.getElementById("precio").value;

            if (
                origen === "" ||
                destino === "" ||
                fecha === "" ||
                plazas === "" ||
                precio === ""
            ) {

                alert("Por favor, completa todos los campos.");

                return false;
            }

            if (origen.toLowerCase() === destino.toLowerCase()) {

                alert("El origen y el destino no pueden ser iguales.");

                return false;
            }

            if (Number(plazas) <= 0) {

                alert("Las plazas disponibles deben ser mayores que cero.");

                return false;
            }

            if (Number(precio) <= 0) {

                alert("El precio debe ser mayor que cero.");

                return false;
            }

            return true;
        }

    </script>

</head>

<body>

<div class="contenedor">

    <h1>Registro de vuelos</h1>

    <p>
        Ingresa la información de los vuelos disponibles
        en la agencia de viajes.
    </p>

    <form
        action="guardar_vuelo.php"
        method="post"
        onsubmit="return validarVuelo()"
    >

        <label for="origen">Origen:</label>

        <input
            type="text"
            id="origen"
            name="origen"
            maxlength="50"
            required
        >

        <label for="destino">Destino:</label>

        <input
            type="text"
            id="destino"
            name="destino"
            maxlength="50"
            required
        >

        <label for="fecha">Fecha del vuelo:</label>

        <input
            type="date"
            id="fecha"
            name="fecha"
            required
        >

        <label for="plazas">Plazas disponibles:</label>

        <input
            type="number"
            id="plazas"
            name="plazas"
            min="1"
            required
        >

        <label for="precio">Precio:</label>

        <input
            type="number"
            id="precio"
            name="precio"
            min="1"
            step="0.01"
            required
        >

        <button type="submit">
            Guardar vuelo
        </button>

    </form>

    <h2>Vuelos registrados</h2>

    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Fecha</th>
                    <th>Plazas disponibles</th>
                    <th>Precio</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($vuelo = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo $vuelo["id_vuelo"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($vuelo["origen"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($vuelo["destino"]); ?>
                        </td>

                        <td><?php echo $vuelo["fecha"]; ?></td>

                        <td>
                            <?php echo $vuelo["plazas_disponibles"]; ?>
                        </td>

                        <td>
                            $<?php echo number_format(
                                $vuelo["precio"],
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

        <p>No existen vuelos registrados.</p>

    <?php endif; ?>

    <p>
        <a href="index.php">Volver a la página principal</a>
    </p>

</div>

</body>

</html>