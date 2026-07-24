<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Incluye la clase Destino
require_once "claseDestino.php";

// Recuperar los datos del formulario
$hotel = $_POST["hotel"];
$ciudad = $_POST["ciudad"];
$pais = $_POST["pais"];
$fecha = $_POST["fecha"];
$duracion = $_POST["duracion"];

// Crear el objeto
$viaje = new Destino(
    $hotel,
    $ciudad,
    $pais,
    $fecha,
    $duracion
);

// Si el carrito aún no existe, se crea
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Guardar el viaje en la sesión
$_SESSION["carrito"][] = [
    "hotel" => $hotel,
    "ciudad" => $ciudad,
    "pais" => $pais,
    "fecha" => $fecha,
    "duracion" => $duracion
];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Resultado del viaje</title>

    <link rel="stylesheet" href="styles.css">

</head>

<body>

<div class="contenedor">

    <h1>Solicitud registrada</h1>

    <?php
        echo $viaje->mostrarDestino();
    ?>

    <br>

    <a href="carrito.php">Ver carrito de viajes</a>

    <br><br>

    <a href="index.php">Registrar otro viaje</a>

</div>

</body>

</html>