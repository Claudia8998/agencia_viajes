<?php

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: hoteles.php");

    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$ubicacion = trim($_POST["ubicacion"] ?? "");

$habitaciones = filter_input(
    INPUT_POST,
    "habitaciones",
    FILTER_VALIDATE_INT
);

$tarifa = filter_input(
    INPUT_POST,
    "tarifa",
    FILTER_VALIDATE_FLOAT
);

if (
    $nombre === "" ||
    $ubicacion === "" ||
    $habitaciones === false ||
    $tarifa === false
) {

    die("Error: debes ingresar datos válidos en todos los campos.");
}

if ($habitaciones <= 0) {

    die(
        "Error: las habitaciones disponibles deben ser mayores que cero."
    );
}

if ($tarifa <= 0) {

    die("Error: la tarifa por noche debe ser mayor que cero.");
}

$sql = "INSERT INTO hotel
        (nombre, ubicacion, habitaciones_disponibles, tarifa_noche)
        VALUES (?, ?, ?, ?)";

$consulta = $conexion->prepare($sql);

if (!$consulta) {

    die("Error al preparar la consulta: " . $conexion->error);
}

$consulta->bind_param(
    "ssid",
    $nombre,
    $ubicacion,
    $habitaciones,
    $tarifa
);

if ($consulta->execute()) {

    header("Location: hoteles.php");

    exit;

} else {

    echo "Error al guardar el hotel: " . $consulta->error;
}

$consulta->close();
$conexion->close();

?>