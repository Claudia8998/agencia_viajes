<?php

session_start();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Carrito de viajes</title>

    <link rel="stylesheet" href="styles.css">

</head>


<body>


<div class="contenedor">


<h1>Carrito de viajes</h1>



<?php


if (empty($_SESSION["carrito"])) {


    echo "<p>No existen viajes registrados.</p>";


} else {


    echo "<h2>Reservas seleccionadas</h2>";


    foreach ($_SESSION["carrito"] as $indice => $viaje) {


        echo "<p><strong>Hotel:</strong> " . $viaje["hotel"] . "</p>";

        echo "<p><strong>Ciudad:</strong> " . $viaje["ciudad"] . "</p>";

        echo "<p><strong>País:</strong> " . $viaje["pais"] . "</p>";

        echo "<p><strong>Fecha:</strong> " . $viaje["fecha"] . "</p>";

        echo "<p><strong>Duración:</strong> " . $viaje["duracion"] . " días</p>";


        echo "<a href='eliminar.php?id=$indice'>
                Eliminar viaje
              </a>";


        echo "<hr>";

    }


}



?>


<br>


<a href="index.php">
    Volver al formulario
</a>


</div>


</body>

</html>