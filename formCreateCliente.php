<?php
// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nuevo Cliente - Movilidad Urbana</title>
</head>
<body>
    <h1>Dar de alta nuevo cliente</h1>
    <p><?= $error ?></p>
    <form action="createCliente.php" method="post">
        <p>Nombre: <input type="text" name="nombre"></p>
        <p>Usuario: <input type="text" name="user"></p>
        <p>Contraseña: <input type="password" name="password"></p>
        <p>Email: <input type="email" name="email" value="chemamc3@gmail.com"></p>
        <p>Máx. alquileres: <input type="number" name="maxAlquiler" value="3"></p>
        <input type="submit" name="enviar" value="Crear cliente">
    </form>
    <p><a href="mainAdmin.php">Volver</a></p>
</body>
</html>
