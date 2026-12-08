<?php
require_once "vendor/autoload.php";

// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$cliente = null;
$volver = "mainCliente.php";

// comprobar si es administrador o cliente para obtener los datos
if ($_SESSION["usuario"] == "admin") {
    $volver = "mainAdmin.php";
    $numero = $_GET["numero"] ?? null;

    foreach ($_SESSION["clientes"] as $c) {
        if ($c->getNumero() == $numero) {
            $cliente = $c;
            break;
        }
    }

    if ($cliente == null) {
        header("Location: mainAdmin.php");
        exit();
    }
} else {
    $cliente = $_SESSION["cliente"];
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
    <title>Editar Cliente - Movilidad Urbana</title>
</head>
<body>
    <h1>Editar cliente</h1>
    <p><?= $error ?></p>
    <form action="updateCliente.php" method="post">
        <input type="hidden" name="numero" value="<?= $cliente->getNumero() ?>">
        <p>Nombre: <input type="text" name="nombre" value="<?= $cliente->getNombre() ?>"></p>
        <p>Usuario: <input type="text" name="user" value="<?= $cliente->getUser() ?>"></p>
        <p>Contraseña: <input type="password" name="password" value="<?= $cliente->getPassword() ?>"></p>
        <p>Máx. alquileres: <input type="number" name="maxAlquiler" value="<?= $cliente->getMaxAlquilerConcurrente() ?>"></p>
        <input type="submit" name="enviar" value="Actualizar cliente">
    </form>
    <p><a href="<?= $volver ?>">Volver</a></p>
</body>
</html>
