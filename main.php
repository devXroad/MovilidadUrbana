<?php
// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Movilidad Urbana</title>
</head>
<body>
    <h1>Bienvenido <?= $_SESSION["usuario"] ?></h1>
    <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>
