<?php

require_once "conexion.php";

/* Consulta avanzada */

$sql = "SELECT
            h.nombre,
            COUNT(r.id_reserva) AS total_reservas
        FROM hotel h
        INNER JOIN reserva r
            ON h.id_hotel = r.id_hotel
        GROUP BY h.id_hotel, h.nombre
        HAVING COUNT(r.id_reserva) > 2
        ORDER BY total_reservas DESC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Consulta avanzada</title>

<link rel="stylesheet" href="styles.css">

</head>

<body>

<div class="contenedor">

<h1>Consulta avanzada de reservas</h1>

<p>

Hoteles que poseen más de dos reservas registradas.

</p>

<table>

<thead>

<tr>

<th>Hotel</th>

<th>Total de reservas</th>

</tr>

</thead>

<tbody>

<?php

while($fila = $resultado->fetch_assoc()){

?>

<tr>

<td>

<?php echo $fila["nombre"]; ?>

</td>

<td>

<?php echo $fila["total_reservas"]; ?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<p>

<a href="index.php">

Volver al inicio

</a>

</p>

</div>

</body>

</html>