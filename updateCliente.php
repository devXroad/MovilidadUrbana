<?php
require_once "vendor/autoload.php";

// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado bien
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

// Comprobar si ya se ha enviado el formulario
if (isset($_POST["enviar"])) {
    $numero = $_POST["numero"];
    $nombre = trim($_POST["nombre"]);
    $user = trim($_POST["user"]);
    $password = trim($_POST["password"]);
    $maxAlquiler = $_POST["maxAlquiler"];

    $urlError = ($_SESSION["usuario"] == "admin") ? "formUpdateCliente.php?numero=" . $numero : "formUpdateCliente.php";

    // validar que recibimos todos los datos bien
    if (empty($nombre) || empty($user) || empty($password) || !is_numeric($maxAlquiler) || $maxAlquiler < 1) {
        $_SESSION["error"] = "Debes rellenar todos los campos correctamente";
        header("Location: " . $urlError);
        exit();
    }

    if ($user == "admin") {
        $_SESSION["error"] = "No puedes usar ese nombre de usuario";
        header("Location: " . $urlError);
        exit();
    }

    if ($_SESSION["usuario"] == "admin") {
        // comprobar que el usuario no esté repetido en otro cliente
        foreach ($_SESSION["clientes"] as $c) {
            if ($c->getNumero() != $numero && $c->getUser() == $user) {
                $_SESSION["error"] = "El usuario ya existe";
                header("Location: " . $urlError);
                exit();
            }
        }

        // buscar y actualizar el cliente en la sesión
        foreach ($_SESSION["clientes"] as $c) {
            if ($c->getNumero() == $numero) {
                $c->setNombre($nombre);
                $c->setUser($user);
                $c->setPassword($password);
                $c->setMaxAlquilerConcurrente((int)$maxAlquiler);
                break;
            }
        }

        header("Location: mainAdmin.php");
        exit();
    } else {
        // actualizar los datos del propio cliente en la sesión
        $cliente = $_SESSION["cliente"];
        $cliente->setNombre($nombre);
        $cliente->setUser($user);
        $cliente->setPassword($password);
        $cliente->setMaxAlquilerConcurrente((int)$maxAlquiler);
        $_SESSION["usuario"] = $user;

        header("Location: mainCliente.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
