<?php

session_start();

$_SESSION["destino"] = "La Serena";

$_SESSION["fecha_viaje"] = "15-07-2026";

$_SESSION["tipo_hotel"] = "Hotel 5 estrellas";


echo "Preferencias guardadas en la sesión.";

?>