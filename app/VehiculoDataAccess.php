<?php
namespace App\AlquilerMovilidad;

use Database;
use PDO;

require_once __DIR__ . "/../config.inc.php";
require_once __DIR__ . "/../Database.php";

class VehiculoDataAccess {
    private Database $db;

    public function __construct() {
        $this->db = new Database(DSN, USER, PASSWORD);
    }

    private function crearVehiculoDesdeFila(array $fila): Vehiculo {
        if ($fila["tipo_vehiculo"] == "patinete") {
            $vehiculo = new Patinete(
                $fila["titulo"],
                (int)$fila["numero"],
                (float)$fila["precio"],
                (int)$fila["autonomia_km"],
                (int)$fila["velocidad_max_kmh"]
            );
        } elseif ($fila["tipo_vehiculo"] == "bicicleta") {
            $vehiculo = new BicicletaElectrica(
                $fila["titulo"],
                (int)$fila["numero"],
                (float)$fila["precio"],
                (int)$fila["marchas"],
                $fila["tipo_bici"]
            );
        } else {
            $vehiculo = new CocheElectrico(
                $fila["titulo"],
                (int)$fila["numero"],
                (float)$fila["precio"],
                $fila["marca_modelo"],
                (int)$fila["plazas_min"],
                (int)$fila["plazas_max"]
            );
        }

        $vehiculo->alquilado = (bool)$fila["alquilado"];
        return $vehiculo;
    }

    // obtener todos los vehículos
    public function getAll(): array {
        $filas = $this->db->executeQuery("SELECT * FROM vehiculos");

        $vehiculos = [];
        foreach ($filas as $fila) {
            $vehiculos[] = $this->crearVehiculoDesdeFila($fila);
        }

        return $vehiculos;
    }

    // buscar un vehículo por su número
    public function getByNumero(int $numero): ?Vehiculo {
        $sql = "SELECT * FROM vehiculos WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);
        $sentence->execute();

        $fila = $sentence->fetch();
        if ($fila) {
            return $this->crearVehiculoDesdeFila($fila);
        }

        return null;
    }

    // buscar los vehículos alquilados por un cliente
    public function getByCliente(int $clienteId): array {
        $sql = "SELECT * FROM vehiculos WHERE cliente_id = :clienteId";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);
        $sentence->execute();

        $vehiculos = [];
        while ($fila = $sentence->fetch()) {
            $vehiculos[] = $this->crearVehiculoDesdeFila($fila);
        }

        return $vehiculos;
    }

    // insertar un nuevo vehículo
    public function create(Vehiculo $vehiculo): bool {
        $sql = "INSERT INTO vehiculos (titulo, precio, alquilado, tipo_vehiculo, autonomia_km, velocidad_max_kmh, marchas, tipo_bici, marca_modelo, plazas_min, plazas_max)
                VALUES (:titulo, :precio, :alquilado, :tipoVehiculo, :autonomiaKm, :velocidadMax, :marchas, :tipoBici, :marcaModelo, :plazasMin, :plazasMax)";
        $sentence = $this->db->getConnection()->prepare($sql);

        $titulo = $vehiculo->getTitulo();
        $precio = $vehiculo->getPrecio();
        $alquilado = $vehiculo->alquilado ? 1 : 0;
        $tipoVehiculo = "";
        $autonomiaKm = null;
        $velocidadMax = null;
        $marchas = null;
        $tipoBici = null;
        $marcaModelo = null;
        $plazasMin = null;
        $plazasMax = null;

        if ($vehiculo instanceof Patinete) {
            $tipoVehiculo = "patinete";
            $autonomiaKm = $vehiculo->getAutonomiaKm();
            $velocidadMax = $vehiculo->getVelocidadMaxKmH();
        } elseif ($vehiculo instanceof BicicletaElectrica) {
            $tipoVehiculo = "bicicleta";
            $marchas = $vehiculo->getMarchas();
            $tipoBici = $vehiculo->getTipo();
        } elseif ($vehiculo instanceof CocheElectrico) {
            $tipoVehiculo = "coche";
            $marcaModelo = $vehiculo->getMarcaModelo();
            $plazasMin = $vehiculo->getPlazasMin();
            $plazasMax = $vehiculo->getPlazasMax();
        }

        $sentence->bindParam(":titulo", $titulo, PDO::PARAM_STR);
        $sentence->bindParam(":precio", $precio);
        $sentence->bindParam(":alquilado", $alquilado, PDO::PARAM_INT);
        $sentence->bindParam(":tipoVehiculo", $tipoVehiculo, PDO::PARAM_STR);
        $sentence->bindParam(":autonomiaKm", $autonomiaKm);
        $sentence->bindParam(":velocidadMax", $velocidadMax);
        $sentence->bindParam(":marchas", $marchas);
        $sentence->bindParam(":tipoBici", $tipoBici);
        $sentence->bindParam(":marcaModelo", $marcaModelo);
        $sentence->bindParam(":plazasMin", $plazasMin);
        $sentence->bindParam(":plazasMax", $plazasMax);

        return $sentence->execute();
    }

    // actualizar un vehículo
    public function update(Vehiculo $vehiculo): bool {
        $sql = "UPDATE vehiculos
                SET titulo = :titulo, precio = :precio, alquilado = :alquilado,
                    autonomia_km = :autonomiaKm, velocidad_max_kmh = :velocidadMax,
                    marchas = :marchas, tipo_bici = :tipoBici,
                    marca_modelo = :marcaModelo, plazas_min = :plazasMin, plazas_max = :plazasMax
                WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);

        $numero = $vehiculo->getNumero();
        $titulo = $vehiculo->getTitulo();
        $precio = $vehiculo->getPrecio();
        $alquilado = $vehiculo->alquilado ? 1 : 0;
        $autonomiaKm = null;
        $velocidadMax = null;
        $marchas = null;
        $tipoBici = null;
        $marcaModelo = null;
        $plazasMin = null;
        $plazasMax = null;

        if ($vehiculo instanceof Patinete) {
            $autonomiaKm = $vehiculo->getAutonomiaKm();
            $velocidadMax = $vehiculo->getVelocidadMaxKmH();
        } elseif ($vehiculo instanceof BicicletaElectrica) {
            $marchas = $vehiculo->getMarchas();
            $tipoBici = $vehiculo->getTipo();
        } elseif ($vehiculo instanceof CocheElectrico) {
            $marcaModelo = $vehiculo->getMarcaModelo();
            $plazasMin = $vehiculo->getPlazasMin();
            $plazasMax = $vehiculo->getPlazasMax();
        }

        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);
        $sentence->bindParam(":titulo", $titulo, PDO::PARAM_STR);
        $sentence->bindParam(":precio", $precio);
        $sentence->bindParam(":alquilado", $alquilado, PDO::PARAM_INT);
        $sentence->bindParam(":autonomiaKm", $autonomiaKm);
        $sentence->bindParam(":velocidadMax", $velocidadMax);
        $sentence->bindParam(":marchas", $marchas);
        $sentence->bindParam(":tipoBici", $tipoBici);
        $sentence->bindParam(":marcaModelo", $marcaModelo);
        $sentence->bindParam(":plazasMin", $plazasMin);
        $sentence->bindParam(":plazasMax", $plazasMax);

        return $sentence->execute();
    }

    // buscar los vehículos disponibles
    public function getDisponibles(): array {
        $filas = $this->db->executeQuery("SELECT * FROM vehiculos WHERE alquilado = 0");

        $vehiculos = [];
        foreach ($filas as $fila) {
            $vehiculos[] = $this->crearVehiculoDesdeFila($fila);
        }

        return $vehiculos;
    }

    // alquilar un vehículo a un cliente
    public function alquilar(int $numeroVehiculo, int $clienteId): bool {
        $sql = "UPDATE vehiculos SET alquilado = 1, cliente_id = :clienteId WHERE numero = :numero AND alquilado = 0";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);
        $sentence->bindParam(":numero", $numeroVehiculo, PDO::PARAM_INT);

        return $sentence->execute() && $sentence->rowCount() > 0;
    }

    // devolver un vehículo alquilado por un cliente
    public function devolver(int $numeroVehiculo, int $clienteId): bool {
        $sql = "UPDATE vehiculos SET alquilado = 0, cliente_id = NULL WHERE numero = :numero AND cliente_id = :clienteId";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":numero", $numeroVehiculo, PDO::PARAM_INT);
        $sentence->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);

        return $sentence->execute() && $sentence->rowCount() > 0;
    }

    // eliminar vehículo por su número
    public function delete(int $numero): bool {
        $sql = "DELETE FROM vehiculos WHERE numero = :numero";
        $sentence = $this->db->getConnection()->prepare($sql);
        $sentence->bindParam(":numero", $numero, PDO::PARAM_INT);

        return $sentence->execute();
    }
}
