<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;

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

    <h2>Listado de alquileres</h2>
    <ul>
        <?php
        foreach ($cliente->getAlquileres() as $vehiculo) {
            echo "<li>" . $vehiculo->getNumero() . " - " . $vehiculo->getTitulo() . " (" . $vehiculo->getPrecio() . "€)</li>";
        }
        ?>
    </ul>
</body>
</html>
