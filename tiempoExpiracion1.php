<?php

// Aumentar el tiempo de vida de la sesión a 1 hora
ini_set("session.gc_maxlifetime", 3600);

session_start();

echo "Sesión configurada correctamente.";

?>