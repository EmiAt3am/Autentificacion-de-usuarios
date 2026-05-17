<?php
session_start();

// Destruir las variables de sesión
session_unset();

// Destruir la sesion 
session_destroy();

// Redirigir inicio de sesion
header("Location: login.html");
exit();
?>