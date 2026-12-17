<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;
use App\AlquilerMovilidad\VehiculoDataAccess;

session_start();

if (!isset($_SESSION["usuario"]) || !isset($_SESSION["cliente_numero"])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET["numero"])) {
    $numeroVehiculo = (int)$_GET["numero"];
    $clienteId = (int)$_SESSION["cliente_numero"];

    $clienteDA = new ClienteDataAccess();
    $vehiculoDA = new VehiculoDataAccess();

    if ($vehiculoDA->devolver($numeroVehiculo, $clienteId)) {
        $alquileresActuales = $vehiculoDA->getByCliente($clienteId);
        $clienteDA->actualizarNumAlquilados($clienteId, count($alquileresActuales));
        $_SESSION["mensaje"] = "Vehículo devuelto correctamente";
    } else {
        $_SESSION["error"] = "No se ha podido devolver el vehículo";
    }
}

header("Location: mainCliente.php");
exit();
