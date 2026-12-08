<?php
namespace App\AlquilerMovilidad;

use App\AlquilerMovilidad\Util\VehiculoYaAlquiladoException;
use App\AlquilerMovilidad\Util\CupoSuperadoException;
use App\AlquilerMovilidad\Util\VehiculoNoEncontradoException;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

class Cliente{
    private int $numVehiculosAlquilados = 0;
    private array $vehiculosAlquilados= [];
    private Logger $log;

    public function __construct(
        private string $nombre,
        private int $numero,
        private int $maxAlquilerConcurrente = 3,
        private string $user = "",
        private string $password = ""
    ) {
        $this->log = new Logger("MovilidadLogger");
        $this->log->pushHandler(new StreamHandler(__DIR__ . "/../logs/movilidad.log", Level::Debug));
    }

    public function getNumero(): int {
        return $this->numero;
    }

    public function setNumero(int $numero): void {
        $this->numero = $numero;
    }

    public function getNumVehiculosAlquilados(): int {
        return $this->numVehiculosAlquilados;
    }

    public function getUser(): string {
        return $this->user;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getAlquileres(): array {
        return $this->vehiculosAlquilados;
    }

    public function getMaxAlquilerConcurrente(): int {
        return $this->maxAlquilerConcurrente;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setUser(string $user): void {
        $this->user = $user;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    public function setMaxAlquilerConcurrente(int $maxAlquilerConcurrente): void {
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    public function muestraResumen(): void {
        echo "<strong>Cliente: " . $this->nombre . "</strong>";
        echo "<p>Cantidad de alquileres activos: " . count($this->vehiculosAlquilados) . "</p>";
    }

    public function tieneAlquilado(Vehiculo $vehiculo): bool{
        return in_array($vehiculo, $this->vehiculosAlquilados, true); //true para comprobar que sea exactamente el mismo objeto
    }

    public function alquilar(Vehiculo $vehiculo): self {
        if ($this->tieneAlquilado($vehiculo)) {
            $this->log->warning("El cliente {$this->nombre} ya tiene alquilado este vehículo.");
            throw new VehiculoYaAlquiladoException("El cliente <strong>{$this->nombre}</strong> ya tiene alquilado este vehículo.");
        }

        if ($vehiculo->alquilado) {
            $this->log->warning("El vehículo {$vehiculo->titulo} ya está alquilado.");
            throw new VehiculoYaAlquiladoException("El vehículo <strong>{$vehiculo->titulo}</strong> ya está alquilado.");
        }

        if (count($this->vehiculosAlquilados) >= $this->maxAlquilerConcurrente) {
            $this->log->warning("El cliente {$this->nombre} ha alcanzado su límite de {$this->maxAlquilerConcurrente} alquileres simultáneos.");
            throw new CupoSuperadoException("El cliente <strong>{$this->nombre}</strong> ha alcanzado su límite de {$this->maxAlquilerConcurrente} alquileres simultáneos.");
        }

        $this->vehiculosAlquilados[] = $vehiculo;
        $this->numVehiculosAlquilados++;
        $vehiculo->alquilado = true;

        $this->log->info("Vehículo alquilado correctamente por {$this->nombre}.");
        return $this;
    }

    public function devolver(int $numVehiculo): self {
        foreach ($this->vehiculosAlquilados as $indice => $vehiculo) {
            if ($vehiculo->getNumero() === $numVehiculo) {
                $vehiculo->alquilado = false;
                unset($this->vehiculosAlquilados[$indice]);
                $this->numVehiculosAlquilados--;
                $this->log->info("El vehículo {$numVehiculo} ha sido devuelto con éxito.");
                return $this;
            }
        }
        $this->log->warning("El vehículo {$numVehiculo} no estaba alquilado.");
        throw new VehiculoNoEncontradoException("El vehículo {$numVehiculo} no estaba alquilado.");
    }

    public function listaAlquileres():void{
        $this->log->info("Alquileres del cliente {$this->nombre}: " . count($this->vehiculosAlquilados));

        foreach ($this->vehiculosAlquilados as $vehiculo) {
            $vehiculo->muestraResumen();
        }
    }

}