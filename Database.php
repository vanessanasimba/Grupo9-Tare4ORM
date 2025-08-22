<?php
class ConexionDatabase{
    private static $host = "localhost";
    private static $dbName = "biblioteca";
    private static $username = "root";
    private static $password = "";
    private static $conn = null;

     // Evitar instanciación
    private function __construct() {}
    private function __clone() {}
    public function __wakeup() { throw new \Exception("No se puede deserializar"); }

    public static function conexion(): PDO {
        if (self::$conn === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbName . ";charset=utf8mb4";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,     // Lanza excepciones en errores
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,           // Fetch por defecto
                PDO::ATTR_EMULATE_PREPARES   => false,                      // Prepared statements nativos
            ];

            try {
                self::$conn = new PDO($dsn, self::$username, self::$password, $opciones);
            } catch (PDOException $e) {
                // En producción, registra el error en logs y muestra un mensaje genérico
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$conn;
    }

    public static function cerrar(): void {
        self::$conn = null;
    }

}