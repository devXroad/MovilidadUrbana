<?php
require_once "autoload.php";

use App\AlquilerMovilidad\Cliente;

// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

// Comprobar si ya se ha enviado el formulario
if (isset($_POST["enviar"])) {
    $nombre = trim($_POST["nombre"]);
    $user = trim($_POST["user"]);
    $password = trim($_POST["password"]);
    $maxAlquiler = $_POST["maxAlquiler"];

    // validar que recibimos todos los datos bien
    if (empty($nombre) || empty($user) || empty($password) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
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
} else {
    header("Location: formCreateCliente.php");
    exit();
}
