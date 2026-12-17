<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\Cliente;
use App\AlquilerMovilidad\ClienteDataAccess;

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$clienteDA = new ClienteDataAccess();

if (isset($_GET["validado"]) && $_GET["validado"] == 1) {
    $nombre = trim($_GET["nombre"] ?? "");
    $user = trim($_GET["user"] ?? "");
    $password = trim($_GET["password"] ?? "");
    $maxAlquiler = $_GET["maxAlquiler"] ?? "";

    if (empty($nombre) || empty($user) || empty($password) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
        $_SESSION["error"] = "Datos de confirmación incorrectos";
        header("Location: formCreateCliente.php");
        exit();
    }

    if ($clienteDA->getByUser($user) != null || $user == "admin") {
        $_SESSION["error"] = "El usuario ya existe";
        header("Location: formCreateCliente.php");
        exit();
    }

    $nuevoCliente = new Cliente($nombre, 0, (int)$maxAlquiler, $user, $password);
    $clienteDA->create($nuevoCliente);

    header("Location: mainAdmin.php");
    exit();

} elseif (isset($_POST["enviar"])) {
    $nombre = trim($_POST["nombre"]);
    $user = trim($_POST["user"]);
    $password = trim($_POST["password"]);
    $maxAlquiler = $_POST["maxAlquiler"];
    $email = trim($_POST["email"] ?? "chemamc3@gmail.com");

    if (empty($nombre) || empty($user) || empty($password) || empty($email) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
        $_SESSION["error"] = "Debes rellenar todos los campos correctamente";
        header("Location: formCreateCliente.php");
        exit();
    }

    if ($clienteDA->getByUser($user) != null || $user == "admin") {
        $_SESSION["error"] = "El usuario ya existe";
        header("Location: formCreateCliente.php");
        exit();
    }

    $enlace = "http://" . $_SERVER["HTTP_HOST"] . $_SERVER["PHP_SELF"]
        . "?validado=1"
        . "&nombre=" . urlencode($nombre)
        . "&user=" . urlencode($user)
        . "&password=" . urlencode($password)
        . "&maxAlquiler=" . urlencode($maxAlquiler);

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
