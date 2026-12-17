<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\Patinete;
use App\AlquilerMovilidad\BicicletaElectrica;
use App\AlquilerMovilidad\CocheElectrico;
use App\AlquilerMovilidad\VehiculoDataAccess;

session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] != "admin") {
    header("Location: index.php");
    exit();
}

if (isset($_POST["enviar"])) {
    $titulo = trim($_POST["titulo"] ?? "");
    $precio = $_POST["precio"] ?? "";
    $tipo = $_POST["tipo_vehiculo"] ?? "";

    if (empty($titulo) || !is_numeric($precio) || $precio <= 0) {
        $_SESSION["error"] = "Debes introducir un título y un precio válidos";
        header("Location: formCreateVehiculo.php");
        exit();
    }

    if ($tipo == "patinete") {
        $autonomia = (int)($_POST["autonomia_km"] ?? 0);
        $velocidad = (int)($_POST["velocidad_max_kmh"] ?? 0);
        $vehiculo = new Patinete($titulo, 0, (float)$precio, $autonomia, $velocidad);
    } elseif ($tipo == "bicicleta") {
        $marchas = (int)($_POST["marchas"] ?? 0);
        $tipoBici = trim($_POST["tipo_bici"] ?? "");
        $vehiculo = new BicicletaElectrica($titulo, 0, (float)$precio, $marchas, $tipoBici);
    } elseif ($tipo == "coche") {
        $marcaModelo = trim($_POST["marca_modelo"] ?? "");
        $plazasMin = (int)($_POST["plazas_min"] ?? 1);
        $plazasMax = (int)($_POST["plazas_max"] ?? 5);
        $vehiculo = new CocheElectrico($titulo, 0, (float)$precio, $marcaModelo, $plazasMin, $plazasMax);
    } else {
        $_SESSION["error"] = "Tipo de vehículo no válido";
        header("Location: formCreateVehiculo.php");
        exit();
    }

    $vehiculoDA = new VehiculoDataAccess();
    $vehiculoDA->create($vehiculo);

    header("Location: mainAdmin.php");
    exit();
} else {
    header("Location: formCreateVehiculo.php");
    exit();
}
