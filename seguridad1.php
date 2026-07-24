<?php

session_start();

session_regenerate_id(true);

$_SESSION["cliente_temporal"] = true;

echo "Sesión iniciada y protegida correctamente.";

?>