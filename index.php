<?php

session_start();

// Crear el carrito si todavía no existe
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}


// Función para mostrar una oferta especial al ingresar al sitio
function mostrarOferta()
{
    echo "
    <script>
        alert(\"✈ Oferta especial: Reserva tu próximo viaje y recibe descuentos en paquetes turísticos.\");
    </script>
    ";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agencia de Viajes</title>

    <link rel="stylesheet" href="styles.css">

</head>


<body>


<?php

// Mostrar oferta al ingresar al sitio
mostrarOferta();

?>


<div class="contenedor">


<h1>Agencia de Viajes</h1>


<p>
     Busca vuelos, hoteles y paquetes turísticos de forma rápida y segura para planificar tu próximo viaje.
</p>


<p>
    <a href="carrito.php">🛒 Mi carrito de viajes</a>
</p>


<h2>Formulario de viaje</h2>


<form action="procesar.php" method="POST">


    <label>Nombre del hotel:</label>

    <input 
    type="text" 
    name="hotel"
    required>


    <label>Ciudad:</label>

    <input 
    type="text" 
    name="ciudad"
    required>


    <label>País:</label>

    <input 
    type="text" 
    name="pais"
    required>


    <label>Fecha de viaje:</label>

    <input 
    type="date" 
    name="fecha"
    required>


    <label>Duración del viaje:</label>

    <input 
    type="number" 
    name="duracion"
    min="1"
    required>


    <button type="submit">
        Registrar viaje
    </button>


</form>


</div>


</body>

</html>
