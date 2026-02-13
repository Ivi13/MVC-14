<?php
class conexionBD
{

    private static $conexion = null;

    public static function obtenerConexion()
    {

        if (self::$conexion === null) {

            $host = "localhost";
            $baseDatos = "centro2";
            $usuario = "root";
            $password = "root123";

            try {
                $dsn = "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4";
                self::$conexion = new PDO($dsn, $usuario, $password);

                self::$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error con la conexión a la base de datos");
            }
        }
        return self::$conexion;
    }
}
?>