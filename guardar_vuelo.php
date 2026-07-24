<?php

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: vuelos.php");

    exit;
}

$origen = trim($_POST["origen"] ?? "");
$destino = trim($_POST["destino"] ?? "");
$fecha = $_POST["fecha"] ?? "";

$plazas = filter_input(
    INPUT_POST,
    "plazas",
    FILTER_VALIDATE_INT
);

$precio = filter_input(
    INPUT_POST,
    "precio",
    FILTER_VALIDATE_FLOAT
);

if (
    $origen === "" ||
    $destino === "" ||
    $fecha === "" ||
    $plazas === false ||
    $precio === false
) {

    die("Error: debes ingresar datos válidos en todos los campos.");
}

if (strcasecmp($origen, $destino) === 0) {

    die("Error: el origen y el destino no pueden ser iguales.");
}

if ($plazas <= 0) {

    die("Error: las plazas disponibles deben ser mayores que cero.");
}

if ($precio <= 0) {

    die("Error: el precio debe ser mayor que cero.");
}

$sql = "INSERT INTO vuelo
        (origen, destino, fecha, plazas_disponibles, precio)
        VALUES (?, ?, ?, ?, ?)";

$consulta = $conexion->prepare($sql);

if (!$consulta) {

    die("Error al preparar la consulta: " . $conexion->error);
}

$consulta->bind_param(
    "sssid",
    $origen,
    $destino,
    $fecha,
    $plazas,
    $precio
);

if ($consulta->execute()) {

    header("Location: vuelos.php");

    exit;

} else {

    echo "Error al guardar el vuelo: " . $consulta->error;
}

$consulta->close();
$conexion->close();

?>