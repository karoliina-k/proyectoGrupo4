<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'portal_alquiler');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Conexion
{
    private static ?PDO $pdo = null;

    private function __construct()
    {
    }

    public static function obtener(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // consultas preparadas reales
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Error de conexión a la base de datos: ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
