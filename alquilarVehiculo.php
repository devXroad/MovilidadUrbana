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

    $cliente = $clienteDA->getByNumero($clienteId);
    $alquileresActuales = $vehiculoDA->getByCliente($clienteId);

    // comprobar que no supere su límite de alquileres
    if (count($alquileresActuales) >= $cliente->getMaxAlquilerConcurrente()) {
        $_SESSION["error"] = "Has alcanzado el límite de " . $cliente->getMaxAlquilerConcurrente() . " alquileres simultáneos";
    } elseif ($vehiculoDA->alquilar($numeroVehiculo, $clienteId)) {
        $clienteDA->actualizarNumAlquilados($clienteId, count($alquileresActuales) + 1);
        $_SESSION["mensaje"] = "Vehículo alquilado correctamente";
    } else {
        $_SESSION["error"] = "El vehículo no está disponible";
    }
}

header("Location: mainCliente.php");
exit();
