<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$clienteDA = new ClienteDataAccess();
$clientes = $clienteDA->getAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Panel Administrador - Movilidad Urbana</title>
</head>
<body>
    <h1>Bienvenido <?= $_SESSION["usuario"] ?></h1>
    <p><a href="logout.php">Cerrar sesión</a></p>

    <h2>Listado de clientes</h2>
    <p><a href="formCreateCliente.php">Nuevo cliente</a></p>
    <ul>
        <?php
        foreach ($clientes as $cliente) {
            echo "<li>" . $cliente->getNumero() . " - " . $cliente->getNombre() . " (Usuario: " . $cliente->getUser() . ") ";
            echo "<a href='formUpdateCliente.php?numero=" . $cliente->getNumero() . "'>Editar</a> ";
            echo "<a href='removeCliente.php?numero=" . $cliente->getNumero() . "' onclick='return confirm(\"¿Seguro que quieres eliminar este cliente?\")'>Eliminar</a>";
            echo "</li>";
        }
        ?>
    </ul>

    <h2>Listado de vehículos</h2>
    <ul>
        <?php
        foreach ($_SESSION["vehiculos"] as $vehiculo) {
            echo "<li>" . $vehiculo->getNumero() . " - " . $vehiculo->getTitulo() . " (" . $vehiculo->getPrecio() . "€)</li>";
        }
        ?>
    </ul>
</body>
</html>
