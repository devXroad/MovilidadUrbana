<?php
session_start();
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
    <title>Login</title>
</head>
<body>
    <p><?= $error ?></p>
    <form action="login.php" method="post">
        <p>Usuario: <input type="text" name="usuario"></p>
        <p>Contraseña: <input type="password" name="password"></p>
        <input type="submit" name="enviar" value="Enviar">
    </form>
</body>
</html>
