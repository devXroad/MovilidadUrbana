<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] != "admin") {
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
    <title>Nuevo Vehículo - Movilidad Urbana</title>
</head>
<body>
    <h1>Dar de alta nuevo vehículo</h1>
    <p><?= $error ?></p>
    <form action="createVehiculo.php" method="post">
        <p>Título: <input type="text" name="titulo"></p>
        <p>Precio: <input type="number" step="0.01" name="precio"></p>
        <p>Tipo:
            <select name="tipo_vehiculo">
                <option value="patinete">Patinete</option>
                <option value="bicicleta">Bicicleta eléctrica</option>
                <option value="coche">Coche eléctrico</option>
            </select>
        </p>

        <h3>Si es patinete</h3>
        <p>Autonomía (km): <input type="number" name="autonomia_km"></p>
        <p>Velocidad máx (km/h): <input type="number" name="velocidad_max_kmh" value="25"></p>

        <h3>Si es bicicleta eléctrica</h3>
        <p>Marchas: <input type="number" name="marchas"></p>
        <p>Tipo bici: <input type="text" name="tipo_bici"></p>

        <h3>Si es coche eléctrico</h3>
        <p>Marca y modelo: <input type="text" name="marca_modelo"></p>
        <p>Plazas mín: <input type="number" name="plazas_min"></p>
        <p>Plazas máx: <input type="number" name="plazas_max"></p>

        <input type="submit" name="enviar" value="Crear vehículo">
    </form>
    <p><a href="mainAdmin.php">Volver</a></p>
</body>
</html>
