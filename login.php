<?php
require_once "vendor/autoload.php";

use App\AlquilerMovilidad\Cliente;
use App\AlquilerMovilidad\Patinete;
use App\AlquilerMovilidad\CocheElectrico;
use App\AlquilerMovilidad\BicicletaElectrica;

session_start();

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
        // instanciar vehículos de prueba
        $v1 = new CocheElectrico("Tesla Model 3", 1, 19.99, "Tesla Model 3", 5, 5);
        $v2 = new CocheElectrico("Nissan Leaf", 2, 49.99, "Nissan Leaf", 5, 5);
        $v3 = new BicicletaElectrica("Orbea Vibe", 3, 4.5, 3, "Urbana");
        $v4 = new BicicletaElectrica("Specialized Turbo", 4, 4.5, 7, "Mixta");
        $v5 = new Patinete("Ninebot Max", 5, 3, 65);
        $v6 = new Patinete("Xiaomi Pro 2", 6, 3.5, 45);

        $vehiculos = [$v1, $v2, $v3, $v4, $v5, $v6];

        // instanciar clientes de prueba con su user y password
        $c1 = new Cliente("Amancio Ortega", 1, 3, "usuario", "usuario");
        $c2 = new Cliente("Pablo Picasso", 2, 2, "pablo", "1234");

        // alquilar algunos vehículos de prueba
        $c1->alquilar($v1);
        $c1->alquilar($v3);
        $c2->alquilar($v5);

        $clientes = [$c1, $c2];

        // comprobar si es el administrador
        if ($usuario == "admin" && $password == "admin") {
            $_SESSION["usuario"] = $usuario;
            $_SESSION["clientes"] = $clientes;
            $_SESSION["vehiculos"] = $vehiculos;

            // cargar la página de administrador
            header("Location: mainAdmin.php");
            exit();
        }

        // comprobar si coincide con alguno de los clientes
        $clienteEncontrado = null;
        foreach ($clientes as $cliente) {
            if ($cliente->getUser() == $usuario && $cliente->getPassword() == $password) {
                $clienteEncontrado = $cliente;
                break;
            }
        }

        if ($clienteEncontrado != null) {
            // almacenar usuario y objeto cliente en la sesión
            $_SESSION["usuario"] = $clienteEncontrado->getUser();
            $_SESSION["cliente"] = $clienteEncontrado;

            // cargar la página del cliente
            header("Location: mainCliente.php");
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
