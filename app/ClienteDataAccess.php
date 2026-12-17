<?php
namespace App\AlquilerMovilidad;

use Database;
use PDO;

require_once __DIR__ . "/../config.inc.php";
require_once __DIR__ . "/../Database.php";

class ClienteDataAccess {
    private Database $db;

    public function __construct() {
        $this->db = new Database(DSN, USER, PASSWORD);
    }

    // obtener todos los clientes
    public function getAll(): array {
        $filas = $this->db->executeQuery("SELECT * FROM cliente");

        $clientes = [];
        foreach ($filas as $fila) {
            $clientes[] = new Cliente(
                $fila["nombre"],
                (int)$fila["numero"],
                (int)$fila["max_alquiler_concurrente"],
                $fila["user"],
                $fila["password"]
            );
        }

        return $clientes;
    }

    // buscar un cliente por su número
    public function getByNumero(int $numero): ?Cliente {
        $sql = "SELECT * FROM cliente WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);
        $sentence->execute();

        $fila = $sentence->fetch();
        if ($fila) {
            return new Cliente(
                $fila["nombre"],
                (int)$fila["numero"],
                (int)$fila["max_alquiler_concurrente"],
                $fila["user"],
                $fila["password"]
            );
        }

        return null;
    }

    // buscar un cliente por usuario
    public function getByUser(string $user): ?Cliente {
        $sql = "SELECT * FROM cliente WHERE user = :user";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":user", $user, PDO::PARAM_STR);
        $sentence->execute();

        $fila = $sentence->fetch();
        if ($fila) {
            return new Cliente(
                $fila["nombre"],
                (int)$fila["numero"],
                (int)$fila["max_alquiler_concurrente"],
                $fila["user"],
                $fila["password"]
            );
        }

        return null;
    }

    // insertar un nuevo cliente
    public function create(Cliente $cliente): bool {
        $sql = "INSERT INTO cliente (nombre, user, password, max_alquiler_concurrente)
                VALUES (:nombre, :user, :password, :maxAlquiler)";
        $sentence = $this->db->getConnection()->prepare($sql);

        $nombre = $cliente->getNombre();
        $user = $cliente->getUser();
        $password = $cliente->getPassword();
        $maxAlquiler = $cliente->getMaxAlquilerConcurrente();

        $sentence->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $sentence->bindParam(":user", $user, PDO::PARAM_STR);
        $sentence->bindParam(":password", $password, PDO::PARAM_STR);
        $sentence->bindParam(":maxAlquiler", $maxAlquiler, PDO::PARAM_INT);

        return $sentence->execute();
    }

    // actualizar los datos de un cliente
    public function update(Cliente $cliente): bool {
        $sql = "UPDATE cliente
                SET nombre = :nombre, user = :user, password = :password, max_alquiler_concurrente = :maxAlquiler
                WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);

        $numero = $cliente->getNumero();
        $nombre = $cliente->getNombre();
        $user = $cliente->getUser();
        $password = $cliente->getPassword();
        $maxAlquiler = $cliente->getMaxAlquilerConcurrente();

        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);
        $sentence->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $sentence->bindParam(":user", $user, PDO::PARAM_STR);
        $sentence->bindParam(":password", $password, PDO::PARAM_STR);
        $sentence->bindParam(":maxAlquiler", $maxAlquiler, PDO::PARAM_INT);

        return $sentence->execute();
    }

    // actualizar contador de vehículos alquilados
    public function actualizarNumAlquilados(int $numero, int $cantidad): bool {
        $sql = "UPDATE cliente SET num_vehiculos_alquilados = :cantidad WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);

        return $sentence->execute();
    }

    // eliminar cliente por su número
    public function delete(int $numero): bool {
        $sql = "DELETE FROM cliente WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);

        return $sentence->execute();
    }
}