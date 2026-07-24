<?php

require_once "conexion.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: reservas.php");

    exit;
}


/*
El identificador del cliente se asigna automáticamente.
La tarea no solicita una tabla de clientes ni un sistema de inicio de sesión.
*/

$idCliente = 1001;


$fechaReserva = $_POST["fecha_reserva"] ?? "";


$idVuelo = filter_input(
    INPUT_POST,
    "id_vuelo",
    FILTER_VALIDATE_INT
);


$idHotel = filter_input(
    INPUT_POST,
    "id_hotel",
    FILTER_VALIDATE_INT
);


/* Validar que todos los datos sean correctos */

if (
    $fechaReserva === "" ||
    $idVuelo === false ||
    $idVuelo === null ||
    $idHotel === false ||
    $idHotel === null
) {

    die("Error: debes ingresar datos válidos en todos los campos.");
}


if (
    $idVuelo <= 0 ||
    $idHotel <= 0
) {

    die("Error: los identificadores del vuelo y hotel deben ser mayores que cero.");
}


/* Comprobar que el vuelo seleccionado exista */

$consultaVuelo = $conexion->prepare(
    "SELECT id_vuelo
     FROM vuelo
     WHERE id_vuelo = ?"
);


if (!$consultaVuelo) {

    die(
        "Error al preparar la consulta del vuelo: " .
        $conexion->error
    );
}


$consultaVuelo->bind_param(
    "i",
    $idVuelo
);


$consultaVuelo->execute();


$resultadoVuelo = $consultaVuelo->get_result();


if ($resultadoVuelo->num_rows === 0) {

    die("Error: el vuelo seleccionado no existe.");
}


/* Comprobar que el hotel seleccionado exista */

$consultaHotel = $conexion->prepare(
    "SELECT id_hotel
     FROM hotel
     WHERE id_hotel = ?"
);


if (!$consultaHotel) {

    die(
        "Error al preparar la consulta del hotel: " .
        $conexion->error
    );
}


$consultaHotel->bind_param(
    "i",
    $idHotel
);


$consultaHotel->execute();


$resultadoHotel = $consultaHotel->get_result();


if ($resultadoHotel->num_rows === 0) {

    die("Error: el hotel seleccionado no existe.");
}


/* Insertar la reserva en la base de datos */

$sql = "INSERT INTO reserva
        (id_cliente, fecha_reserva, id_vuelo, id_hotel)
        VALUES (?, ?, ?, ?)";


$consulta = $conexion->prepare($sql);


if (!$consulta) {

    die(
        "Error al preparar la consulta: " .
        $conexion->error
    );
}


$consulta->bind_param(
    "isii",
    $idCliente,
    $fechaReserva,
    $idVuelo,
    $idHotel
);


if ($consulta->execute()) {

    header("Location: reservas.php");

    exit;

} else {

    echo "Error al guardar la reserva: " . $consulta->error;
}


$consultaVuelo->close();

$consultaHotel->close();

$consulta->close();

$conexion->close();

?>