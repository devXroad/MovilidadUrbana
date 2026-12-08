<?php
require_once "vendor/autoload.php";

// Recuperar la información de la sesión
session_start();

// comprobar que el usuario se haya identificado como administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] != "admin") {
    header("Location: index.php");
    exit();
}

// comprobar que recibimos el número del cliente a eliminar
if (isset($_GET["numero"])) {
    $numero = $_GET["numero"];

    // buscar y eliminar el cliente de la sesión
    foreach ($_SESSION["clientes"] as $indice => $cliente) {
        if ($cliente->getNumero() == $numero) {
            unset($_SESSION["clientes"][$indice]);
            break;
        }
    }
}

// volver al listado de clientes
header("Location: mainAdmin.php");
exit();
