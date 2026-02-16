<?php
// Clase para gestionar la conexión única a la base de datos
class ConexionBD {
    private static $instancia = null;
    private $conexion;

    private function __construct() {
        try {
            $host = "localhost";
            $db = "centro4";
            $user = "root";
            $pass = "root123";
            $charset = "utf8mb4";
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->conexion = new PDO($dsn, $user, $pass, $opciones);
        } catch (PDOException $e) {
            self::logError("Error de conexion: " . $e->getMessage());
            die("No se ha podido conectar a la base de datos :(");
        }
    }

    public static function getInstancia() {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia->conexion;
    }

    public static function logError($mensaje) {
        $fecha = date("Y-m-d H:i:s");
        $contenido = "[$fecha] $mensaje\n";
        file_put_contents("../storage/errores.log", $contenido, FILE_APPEND);
    }
}