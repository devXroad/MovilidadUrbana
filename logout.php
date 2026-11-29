<?php
// Recuperar la información de la sesión
session_start();

// destruirla
session_unset();
session_destroy();
header("Location: index.php");
exit();
