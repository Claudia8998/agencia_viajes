<?php

// Configurar seguridad de la cookie de sesión
session_set_cookie_params([
    "httponly" => true,
    "secure" => true
]);

session_start();

$_SESSION["reserva_activa"] = true;

echo "Cookie de sesión protegida.";

?>