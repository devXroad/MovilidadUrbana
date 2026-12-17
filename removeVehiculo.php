<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\VehiculoDataAccess;

session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] != "admin") {
    header("Location: index.php");
    exit();
}

if (isset($_GET["numero"])) {
    $vehiculoDA = new VehiculoDataAccess();
    $vehiculoDA->delete((int)$_GET["numero"]);
}

header("Location: mainAdmin.php");
exit();
