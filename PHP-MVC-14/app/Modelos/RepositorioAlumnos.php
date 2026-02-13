<?php
// app/Modelos/RepositorioAlumnos.php

require_once __DIR__ . '/ConexionBD.php';
require_once __DIR__ . '/Alumno.php';

class RepositorioAlumnos
{
    private $conexion;

    function __construct()
    {
        $this->conexion = ConexionBD::obtenerConexion();
    }

    // CREATE: insertar un alumno
    function insertar($alumno)
    {
    $sql = "INSERT INTO alumnos (nombre, email, edad)
            VALUES (:nombre, :email, :edad)";

    $stmt = $this->conexion->prepare($sql);

    $stmt->execute([
        ':nombre' => $alumno->nombre,
        ':email'  => $alumno->email,
        ':edad'   => (int) $alumno->edad
    ]);
    }

    // READ: obtener todos los alumnos
    function obtenerTodos()
    {
        $sql = "SELECT * FROM alumnos ORDER BY fecha_creacion DESC";
        $stmt = $this->conexion->query($sql);

        $alumnos = [];

        // fetch(PDO::FETCH_ASSOC) devuelve un array asociativo con la fila
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $alumnos[] = new alumno(
                $fila['id'],
                $fila['nombre'],
                $fila['email'],
                $fila['edad'],
                $fila['fecha_creacion']
            );
        }

        return $alumnos;
    }
}
