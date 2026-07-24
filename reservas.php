<?php

require_once "conexion.php";

/* Consultar los vuelos registrados */

$sqlVuelos = "SELECT id_vuelo, origen, destino, fecha
              FROM vuelo
              ORDER BY id_vuelo ASC";

$resultadoVuelos = $conexion->query($sqlVuelos);


/* Consultar los hoteles registrados */

$sqlHoteles = "SELECT id_hotel, nombre, ubicacion
               FROM hotel
               ORDER BY id_hotel ASC";

$resultadoHoteles = $conexion->query($sqlHoteles);


/* Consultar las reservas registradas */

$sqlReservas = "SELECT
                    r.id_reserva,
                    r.id_cliente,
                    r.fecha_reserva,
                    v.origen,
                    v.destino,
                    h.nombre AS nombre_hotel
                FROM reserva r
                INNER JOIN vuelo v
                    ON r.id_vuelo = v.id_vuelo
                INNER JOIN hotel h
                    ON r.id_hotel = h.id_hotel
                ORDER BY r.id_reserva ASC";

$resultadoReservas = $conexion->query($sqlReservas);

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Registro de reservas</title>

    <link rel="stylesheet" href="styles.css">

    <script>

        function validarReserva() {

            let fecha = document.getElementById("fecha_reserva").value;
            let vuelo = document.getElementById("id_vuelo").value;
            let hotel = document.getElementById("id_hotel").value;

            if (
                fecha === "" ||
                vuelo === "" ||
                hotel === ""
            ) {

                alert("Por favor, completa todos los campos.");

                return false;
            }

            return true;
        }

    </script>

</head>

<body>

<div class="contenedor">

    <h1>Registro de reservas</h1>

    <p>
        Selecciona la fecha, el vuelo y el hotel para registrar
        una reserva de servicio turístico.
    </p>

    <form
        action="guardar_reserva.php"
        method="post"
        onsubmit="return validarReserva()"
    >

        <label for="fecha_reserva">
            Fecha de la reserva:
        </label>

        <input
            type="date"
            id="fecha_reserva"
            name="fecha_reserva"
            required
        >


        <label for="id_vuelo">
            Seleccionar vuelo:
        </label>

        <select
            id="id_vuelo"
            name="id_vuelo"
            required
        >

            <option value="">
                Selecciona un vuelo
            </option>

            <?php while ($vuelo = $resultadoVuelos->fetch_assoc()): ?>

                <option value="<?php echo $vuelo["id_vuelo"]; ?>">

                    <?php

                    echo htmlspecialchars(
                        $vuelo["origen"] .
                        " - " .
                        $vuelo["destino"] .
                        " / " .
                        $vuelo["fecha"]
                    );

                    ?>

                </option>

            <?php endwhile; ?>

        </select>


        <label for="id_hotel">
            Seleccionar hotel:
        </label>

        <select
            id="id_hotel"
            name="id_hotel"
            required
        >

            <option value="">
                Selecciona un hotel
            </option>

            <?php while ($hotel = $resultadoHoteles->fetch_assoc()): ?>

                <option value="<?php echo $hotel["id_hotel"]; ?>">

                    <?php

                    echo htmlspecialchars(
                        $hotel["nombre"] .
                        " - " .
                        $hotel["ubicacion"]
                    );

                    ?>

                </option>

            <?php endwhile; ?>

        </select>


        <button type="submit">
            Guardar reserva
        </button>

    </form>


    <h2>Reservas registradas</h2>


    <?php if (
        $resultadoReservas &&
        $resultadoReservas->num_rows > 0
    ): ?>

        <table>

            <thead>

                <tr>

                    <th>ID reserva</th>
                    <th>ID cliente</th>
                    <th>Fecha</th>
                    <th>Vuelo</th>
                    <th>Hotel</th>

                </tr>

            </thead>

            <tbody>

                <?php while (
                    $reserva = $resultadoReservas->fetch_assoc()
                ): ?>

                    <tr>

                        <td>
                            <?php echo $reserva["id_reserva"]; ?>
                        </td>

                        <td>
                            <?php echo $reserva["id_cliente"]; ?>
                        </td>

                        <td>
                            <?php echo $reserva["fecha_reserva"]; ?>
                        </td>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $reserva["origen"] .
                                " - " .
                                $reserva["destino"]
                            );

                            ?>

                        </td>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $reserva["nombre_hotel"]
                            );

                            ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>No existen reservas registradas.</p>

    <?php endif; ?>


    <p>

        <a href="index.php">
            Volver a la página principal
        </a>

    </p>

</div>

</body>

</html>