<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;

session_start();

if (isset($_POST["enviar"])) {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    if (empty($usuario) || empty($password)) {
        $_SESSION["error"] = "Debes introducir un usuario y contraseña";
        header("Location: index.php");
        exit();
    } else {
        if ($usuario == "admin" && $password == "admin") {
            $_SESSION["usuario"] = $usuario;

            header("Location: mainAdmin.php");
            exit();
        }

        $clienteDA = new ClienteDataAccess();
        $clienteEncontrado = $clienteDA->getByUser($usuario);

        if ($clienteEncontrado != null && $clienteEncontrado->getPassword() == $password) {
            $_SESSION["usuario"] = $clienteEncontrado->getUser();
            $_SESSION["cliente_numero"] = $clienteEncontrado->getNumero();

            header("Location: mainCliente.php");
            exit();
        } else {
            $_SESSION["error"] = "Usuario o contraseña incorrectos";
            header("Location: index.php");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
