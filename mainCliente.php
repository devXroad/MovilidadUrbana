<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;
use App\AlquilerMovilidad\VehiculoDataAccess;

session_start();

if (!isset($_SESSION["usuario"]) || !isset($_SESSION["cliente_numero"])) {
    header("Location: index.php");
    exit();
}

$clienteDA = new ClienteDataAccess();
$cliente = $clienteDA->getByNumero($_SESSION["cliente_numero"]);

if ($cliente == null) {
    header("Location: index.php");
    exit();
}

$vehiculoDA = new VehiculoDataAccess();
$alquileres = $vehiculoDA->getByCliente($cliente->getNumero());
$disponibles = $vehiculoDA->getDisponibles();

$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);

$mensaje = $_SESSION["mensaje"] ?? "";
unset($_SESSION["mensaje"]);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Panel Cliente - Movilidad Urbana</title>
</head>
<body>
    <h1>Bienvenido <?= $_SESSION["usuario"] ?></h1>
    <p><a href="logout.php">Cerrar sesión</a></p>
    <p><a href="formUpdateCliente.php">Editar mis datos</a></p>

    <p><?= $error ?></p>
    <p><?= $mensaje ?></p>

    <h2>Mis alquileres (<?= count($alquileres) ?> / <?= $cliente->getMaxAlquilerConcurrente() ?>)</h2>
    <ul>
        <?php
        foreach ($alquileres as $vehiculo) {
            echo "<li>" . $vehiculo->getNumero() . " - " . $vehiculo->getTitulo() . " (" . $vehiculo->getPrecio() . "€) ";
            echo "<a href='devolverVehiculo.php?numero=" . $vehiculo->getNumero() . "'>Devolver</a>";
            echo "</li>";
        }
        ?>
    </ul>

    <h2>Vehículos disponibles</h2>
    <ul>
        <?php
        foreach ($disponibles as $vehiculo) {
            echo "<li>" . $vehiculo->getNumero() . " - " . $vehiculo->getTitulo() . " (" . $vehiculo->getPrecio() . "€) ";
            echo "<a href='alquilarVehiculo.php?numero=" . $vehiculo->getNumero() . "'>Alquilar</a>";
            echo "</li>";
        }
        ?>
    </ul>
</body>
</html>
