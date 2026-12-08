<?php
namespace App\AlquilerMovilidad;

use App\AlquilerMovilidad\Cliente;
use App\AlquilerMovilidad\Util\AlquilerMovilidadException;
use App\AlquilerMovilidad\Util\ClienteNoEncontradoException;
use App\AlquilerMovilidad\Util\VehiculoNoEncontradoException;
use App\AlquilerMovilidad\Util\VehiculoYaAlquiladoException;
use App\AlquilerMovilidad\Util\CupoSuperadoException;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

class AlquilerMovilidad {
    private array $vehiculos = [];
    private array $clientes = [];
    private int $numVehiculosAlquilados = 0;
    private int $numTotalAlquileres = 0;
    private Logger $log;

    public function __construct(
        private string $direccion
    ) {
        $this->log = new Logger("MovilidadLogger");
        $this->log->pushHandler(new StreamHandler(__DIR__ . "/../logs/movilidad.log", Level::Debug));
    }

    private function incluirVehiculo(Vehiculo $vehiculo): void {
        $this->vehiculos[] = $vehiculo;
        $this->log->info("Vehículo incluido", [
            "numero" => $vehiculo->getNumero(),
            "titulo" => $vehiculo->getTitulo(),
            "precio" => $vehiculo->getPrecio()
        ]);
    }

    public function incluirPatinete(string $titulo, float $precio, int $autonomiaKm): void {
        $numero = count($this->vehiculos) + 1;
        $patinete = new Patinete($titulo, $numero, $precio, $autonomiaKm);
        $this->incluirVehiculo($patinete);
    }

    public function incluirBicicletaElectrica(string $titulo, float $precio, int $marchas, string $tipo): void {
        $numero = count($this->vehiculos) + 1;
        $nuevaBicicleta = new BicicletaElectrica($titulo, $numero, $precio, $marchas, $tipo);
        $this->incluirVehiculo($nuevaBicicleta);
    }

    public function incluirCocheElectrico(string $titulo, float $precio, string $marcaModelo, int $plazasMin, int $plazasMax): void {
        $numero = count($this->vehiculos) + 1;
        $nuevoCocheElectrico = new CocheElectrico($titulo, $numero, $precio, $marcaModelo, $plazasMin, $plazasMax);
        $this->incluirVehiculo($nuevoCocheElectrico);
    }

    public function incluirCliente(string $nombre, int $maxAlquilerConcurrente = 3): void {
        $numero = count($this->clientes) + 1;
        $nuevoCliente = new Cliente($nombre, $numero, $maxAlquilerConcurrente);
        $this->clientes[] = $nuevoCliente;
        $this->log->info("Cliente incluido", [
            "numero" => $numero,
            "nombre" => $nombre,
            "maxAlquilerConcurrente" => $maxAlquilerConcurrente
        ]);
    }

    public function incluirSocio(string $nombre, int $maxAlquilerConcurrente = 3): void {
        $this->incluirCliente($nombre, $maxAlquilerConcurrente);
    }

    public function listarVehiculos(): void {
        $this->log->info("Catálogo de vehículos", [
            "direccion" => $this->direccion,
            "totalVehiculos" => count($this->vehiculos)
        ]);
        foreach ($this->vehiculos as $vehiculo) {
            $vehiculo->muestraResumen();
        }
    }

    public function listarClientes(): void {
        $this->log->info("Listado de clientes", [
            "direccion" => $this->direccion,
            "totalClientes" => count($this->clientes)
        ]);
        foreach ($this->clientes as $cliente) {
            $cliente->muestraResumen();
        }
    }

    public function listarSocios(): void {
        $this->listarClientes();
    }

    public function alquilarClienteVehiculo(int $numCliente, int $numVehiculo): self {
        try {
            $clienteSeleccionado = null;
            $vehiculoSeleccionado = null;

            foreach ($this->clientes as $cliente) {
                if ($cliente->getNumero() === $numCliente) {
                    $clienteSeleccionado = $cliente;
                    break;
                }
            }

            if ($clienteSeleccionado === null) {
                $this->log->warning("No se ha encontrado el cliente", ["numCliente" => $numCliente]);
                throw new ClienteNoEncontradoException("No se ha encontrado el cliente con identificador: " . $numCliente);
            }

            foreach ($this->vehiculos as $vehiculo) {
                if ($vehiculo->getNumero() === $numVehiculo) {
                    $vehiculoSeleccionado = $vehiculo;
                    break;
                }
            }

            if ($vehiculoSeleccionado === null) {
                $this->log->warning("No se ha encontrado el vehículo", ["numVehiculo" => $numVehiculo]);
                throw new VehiculoNoEncontradoException("No se ha encontrado el vehículo con identificador: " . $numVehiculo);
            }

            $clienteSeleccionado->alquilar($vehiculoSeleccionado);
            $this->numVehiculosAlquilados++;
            $this->numTotalAlquileres++;

            $this->log->info("Alquiler realizado", [
                "numCliente" => $numCliente,
                "numVehiculo" => $numVehiculo
            ]);

        } catch (AlquilerMovilidadException $e) {
            $this->log->warning($e->getMessage(), [
                "numCliente" => $numCliente,
                "numVehiculo" => $numVehiculo
            ]);
        }

        return $this;
    }

    public function alquilarClienteVehiculos(int $numCliente, array $numerosVehiculos): self {
        try {
            $clienteSeleccionado = null;
            foreach ($this->clientes as $cliente) {
                if ($cliente->getNumero() === $numCliente) {
                    $clienteSeleccionado = $cliente;
                    break;
                }
            }

            if ($clienteSeleccionado === null) {
                $this->log->warning("No se ha encontrado el cliente", ["numCliente" => $numCliente]);
                throw new ClienteNoEncontradoException("No se ha encontrado el cliente con identificador: " . $numCliente);
            }

            $vehiculosAAlquilar = [];
            foreach ($numerosVehiculos as $numVehiculo) {
                $vehiculoEncontrado = null;
                foreach ($this->vehiculos as $vehiculo) {
                    if ($vehiculo->getNumero() === $numVehiculo) {
                        $vehiculoEncontrado = $vehiculo;
                        break;
                    }
                }

                if ($vehiculoEncontrado === null) {
                    $this->log->warning("No se ha encontrado el vehículo", [
                        "numCliente" => $numCliente,
                        "numVehiculo" => $numVehiculo
                    ]);
                    throw new VehiculoNoEncontradoException("No se ha encontrado el vehículo con identificador: " . $numVehiculo);
                }

                if ($vehiculoEncontrado->alquilado || $clienteSeleccionado->tieneAlquilado($vehiculoEncontrado)) {
                    $this->log->warning("El vehículo ya está alquilado", [
                        "numCliente" => $numCliente,
                        "numVehiculo" => $numVehiculo,
                        "titulo" => $vehiculoEncontrado->titulo
                    ]);
                    throw new VehiculoYaAlquiladoException("El vehículo {$vehiculoEncontrado->titulo} ya está alquilado.");
                }

                $vehiculosAAlquilar[] = $vehiculoEncontrado;
            }

            foreach ($vehiculosAAlquilar as $vehiculo) {
                $clienteSeleccionado->alquilar($vehiculo);
                $this->numVehiculosAlquilados++;
                $this->numTotalAlquileres++;
            }

            $this->log->info("Alquiler múltiple realizado", [
                "numCliente" => $numCliente,
                "vehiculos" => $numerosVehiculos
            ]);

        } catch (AlquilerMovilidadException $e) {
            $this->log->warning($e->getMessage(), [
                "numCliente" => $numCliente,
                "vehiculos" => $numerosVehiculos
            ]);
        }

        return $this;
    }

    public function devolverClienteVehiculo(int $numCliente, int $numeroVehiculo): self {
        try {
            $clienteSeleccionado = null;
            $vehiculoSeleccionado = null;

            foreach ($this->clientes as $cliente) {
                if ($cliente->getNumero() === $numCliente) {
                    $clienteSeleccionado = $cliente;
                    break;
                }
            }

            if ($clienteSeleccionado === null) {
                $this->log->warning("No se ha encontrado el cliente", ["numCliente" => $numCliente]);
                throw new ClienteNoEncontradoException("No se ha encontrado el cliente con identificador: " . $numCliente);
            }

            foreach ($this->vehiculos as $vehiculo) {
                if ($vehiculo->getNumero() === $numeroVehiculo) {
                    $vehiculoSeleccionado = $vehiculo;
                    break;
                }
            }

            if ($vehiculoSeleccionado === null) {
                $this->log->warning("No se ha encontrado el vehículo", ["numVehiculo" => $numeroVehiculo]);
                throw new VehiculoNoEncontradoException("No se ha encontrado el vehículo con identificador: " . $numeroVehiculo);
            }

            $clienteSeleccionado->devolver($numeroVehiculo);
            $this->numVehiculosAlquilados--;

            $this->log->info("Devolución realizada", [
                "numCliente" => $numCliente,
                "numVehiculo" => $numeroVehiculo
            ]);

        } catch (AlquilerMovilidadException $e) {
            $this->log->warning($e->getMessage(), [
                "numCliente" => $numCliente,
                "numVehiculo" => $numeroVehiculo
            ]);
        }

        return $this;
    }

    public function devolverClienteVehiculos(int $numCliente, array $numerosVehiculos): self {
        foreach ($numerosVehiculos as $numeroVehiculo) {
            $this->devolverClienteVehiculo($numCliente, $numeroVehiculo);
        }
        return $this;
    }

    public function getNumVehiculosAlquilados(): int {
        return $this->numVehiculosAlquilados;
    }

    public function getNumTotalAlquileres(): int {
        return $this->numTotalAlquileres;
    }
}
