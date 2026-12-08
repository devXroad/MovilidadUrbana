<?php
namespace Dwes\AlquilerMovilidad\Util;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Psr\Log\LoggerInterface;

class LogFactory {
    public static function getLogger(string $canal = "MovilidadLogger"): LoggerInterface {
        $log = new Logger($canal);
        $log->pushHandler(new StreamHandler(__DIR__ . "/../../logs/movilidad.log", Level::Debug));
        return $log;
    }
}
