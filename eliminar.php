<?php

session_start();


// Verificar si existe el identificador del viaje

if (isset($_GET["id"])) {


    $id = $_GET["id"];


    // Eliminar el viaje seleccionado

    unset($_SESSION["carrito"][$id]);


    // Reorganizar los índices del arreglo

    $_SESSION["carrito"] = array_values($_SESSION["carrito"]);

}


header("Location: carrito.php");


exit();


?>