<?php

session_start();

// Guardar el momento de la última actividad del usuario
$_SESSION["ultima_actividad"] = time();

echo "Actividad del usuario actualizada.";

?>