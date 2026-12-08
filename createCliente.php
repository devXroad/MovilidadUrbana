<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\Cliente;

// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

// comprobar si llega desde el enlace de confirmación del correo
if (isset($_GET["validado"]) && $_GET["validado"] == 1) {
    $nombre = trim($_GET["nombre"] ?? "");
    $user = trim($_GET["user"] ?? "");
    $password = trim($_GET["password"] ?? "");
    $maxAlquiler = $_GET["maxAlquiler"] ?? "";

    // validar que recibimos todos los datos bien
    if (empty($nombre) || empty($user) || empty($password) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
        $_SESSION["error"] = "Datos de confirmación incorrectos";
        header("Location: formCreateCliente.php");
        exit();
    }

    // comprobar que el usuario no exista ya
    foreach ($_SESSION["clientes"] as $cliente) {
        if ($cliente->getUser() == $user || $user == "admin") {
            $_SESSION["error"] = "El usuario ya existe";
            header("Location: formCreateCliente.php");
            exit();
        }
    }

    // calcular el siguiente número libre para el nuevo cliente
    $numero = 1;
    foreach ($_SESSION["clientes"] as $cliente) {
        if ($cliente->getNumero() >= $numero) {
            $numero = $cliente->getNumero() + 1;
        }
    }

    // crear el nuevo cliente y añadirlo a la sesión
    $nuevoCliente = new Cliente($nombre, $numero, (int)$maxAlquiler, $user, $password);
    $_SESSION["clientes"][] = $nuevoCliente;

    // volver al panel de administrador
    header("Location: mainAdmin.php");
    exit();

} elseif (isset($_POST["enviar"])) {
    $nombre = trim($_POST["nombre"]);
    $user = trim($_POST["user"]);
    $password = trim($_POST["password"]);
    $maxAlquiler = $_POST["maxAlquiler"];
    $email = trim($_POST["email"] ?? "chemamc3@gmail.com");

    // validar que recibimos todos los datos bien
    if (empty($nombre) || empty($user) || empty($password) || empty($email) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
        $_SESSION["error"] = "Debes rellenar todos los campos correctamente";
        header("Location: formCreateCliente.php");
        exit();
    }

    // comprobar que el usuario no exista ya
    foreach ($_SESSION["clientes"] as $cliente) {
        if ($cliente->getUser() == $user || $user == "admin") {
            $_SESSION["error"] = "El usuario ya existe";
            header("Location: formCreateCliente.php");
            exit();
        }
    }

    // construir el enlace de validación para el correo
    $enlace = "http://" . $_SERVER["HTTP_HOST"] . $_SERVER["PHP_SELF"]
        . "?validado=1"
        . "&nombre=" . urlencode($nombre)
        . "&user=" . urlencode($user)
        . "&password=" . urlencode($password)
        . "&maxAlquiler=" . urlencode($maxAlquiler);

    // enviar correo de confirmación con Resend
    $env = parse_ini_file(".env");
    $resend = Resend::client($env["RESEND_API_KEY"]);

    $resend->emails->send([
        'from' => 'chema <onboarding@resend.dev>',
        'to' => [$email],
        'subject' => 'Confirmación de registro - Movilidad Urbana',
        'html' => "<p>Hola $nombre, pulsa el siguiente enlace para confirmar el alta del cliente:</p><p><a href='$enlace'>Confirmar alta</a></p>",
    ]);

    echo "<p>Se ha enviado un correo de confirmación a $email. Revisa tu bandeja de entrada.</p>";
    echo "<p><a href='mainAdmin.php'>Volver al panel</a></p>";
} else {
    header("Location: formCreateCliente.php");
    exit();
}
