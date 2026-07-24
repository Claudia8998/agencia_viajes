<?php

session_start();

$tiempo_maximo = 900; // 15 minutos


if(isset($_SESSION["ultimo_acceso"])){

    if(time() - $_SESSION["ultimo_acceso"] > $tiempo_maximo){

        session_destroy();

        echo "La sesión fue cerrada por seguridad.";

    }

}


// Actualizar tiempo de actividad
$_SESSION["ultimo_acceso"] = time();

?>