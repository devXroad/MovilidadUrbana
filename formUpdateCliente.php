<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$clienteDA = new ClienteDataAccess();
$cliente = null;
$volver = "mainCliente.php";

if ($_SESSION["usuario"] == "admin") {
    $volver = "mainAdmin.php";
    $numero = $_GET["numero"] ?? null;

    if ($numero != null) {
        $cliente = $clienteDA->getByNumero((int)$numero);
    }

    if ($cliente == null) {
        header("Location: mainAdmin.php");
        exit();
    }
} else {
    $cliente = $clienteDA->getByNumero($_SESSION["cliente_numero"]);

    if ($cliente == null) {
        header("Location: index.php");
        exit();
    }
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
