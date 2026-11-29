<?php
session_start();

$usuarios = [
    "admin" => "admin",
    "usuario" => "usuario"
];

// Comprobar si ya se ha enviado el formulario
if (isset($_POST["enviar"])) {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    // validar que recibimos el usuario y contraseña bien
    if (empty($usuario) || empty($password)) {
        $_SESSION["error"] = "Debes introducir un usuario y contraseña";
        header("Location: index.php");
        exit();
    } else {
        if (array_key_exists($usuario, $usuarios) && $usuarios[$usuario] == $password) {
            // almacenar usuario en la sesión
            $_SESSION["usuario"] = $usuario;
            // cargar la página principal
            header("Location: main.php");
            exit();
        } else {
            // volver a pedir las credenciales
            $_SESSION["error"] = "Usuario o contraseña incorrectos";
            header("Location: index.php");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
