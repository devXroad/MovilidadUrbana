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

            // comprobar si es administrador para cargar los datos en la sesión
            if ($usuario == "admin") {
                $_SESSION["clientes"] = [
                    ["numero" => 1, "nombre" => "Amancio Ortega", "user" => "amancio", "password" => "1234", "maxAlquiler" => 3],
                    ["numero" => 2, "nombre" => "Pablo Picasso", "user" => "pablo", "password" => "1234", "maxAlquiler" => 2]
                ];

                $_SESSION["vehiculos"] = [
                    ["numero" => 1, "titulo" => "Tesla Model 3", "precio" => 19.99],
                    ["numero" => 2, "titulo" => "Nissan Leaf", "precio" => 49.99],
                    ["numero" => 3, "titulo" => "Orbea Vibe", "precio" => 4.5],
                    ["numero" => 4, "titulo" => "Specialized Turbo", "precio" => 4.5],
                    ["numero" => 5, "titulo" => "Ninebot Max", "precio" => 3],
                    ["numero" => 6, "titulo" => "Xiaomi Pro 2", "precio" => 3.5]
                ];

                // cargar la página de administrador
                header("Location: mainAdmin.php");
                exit();
            } else {
                // cargar la página principal
                header("Location: main.php");
                exit();
            }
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
