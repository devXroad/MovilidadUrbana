<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\ClienteDataAccess;
use App\AlquilerMovilidad\Patinete;
use App\AlquilerMovilidad\CocheElectrico;
use App\AlquilerMovilidad\BicicletaElectrica;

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
            $v1 = new CocheElectrico("Tesla Model 3", 1, 19.99, "Tesla Model 3", 5, 5);
            $v2 = new CocheElectrico("Nissan Leaf", 2, 49.99, "Nissan Leaf", 5, 5);
            $v3 = new BicicletaElectrica("Orbea Vibe", 3, 4.5, 3, "Urbana");
            $v4 = new BicicletaElectrica("Specialized Turbo", 4, 4.5, 7, "Mixta");
            $v5 = new Patinete("Ninebot Max", 5, 3, 65);
            $v6 = new Patinete("Xiaomi Pro 2", 6, 3.5, 45);

            $_SESSION["usuario"] = $usuario;
            $_SESSION["vehiculos"] = [$v1, $v2, $v3, $v4, $v5, $v6];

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
