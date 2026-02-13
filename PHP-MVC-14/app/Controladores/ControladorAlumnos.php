<?php
// app/Controladores/ControladorAlumnos.php

require_once __DIR__ . '/../Modelos/RepositorioAlumnos.php';
require_once __DIR__ . '/../Modelos/Alumno.php';
require_once __DIR__ . '/../Modelos/ConexionBD.php';

class ControladorAlumnos
{
    private $repositorio;

    function __construct()
    {
        $this->repositorio = new RepositorioAlumnos();
    }

    // READ: listar alumnos
    function listar()
    {
        try {
            $alumnos = $this->repositorio->obtenerTodos();
            $this->renderizar('alumnos/listar', ['alumnos' => $alumnos]);

        } catch (Exception $e) {
            $this->registrarError("LISTAR", $e);
            $this->renderizar('alumnos/listar', [
                'alumnos' => [],
                'error' => 'No se pudieron cargar los alumnos. Revisa errores.log'
            ]);
        }
    }

    // Mostrar formulario
    function crear()
    {
        $this->renderizar('alumnos/crear', [
            'antiguos' => ['nombre' => '', 'edad' => '']
        ]);
    }

    // CREATE: guardar alumno
    function guardar()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header("Location: index.php?accion=crear");
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $edad   = $_POST['edad'] ?? '';

        try {
            $this->validar($nombre, $email, $edad);

            $alumno = new Alumno(
                null,
                $nombre,
                $email,
                (int)$edad,
                date('Y-m-d H:i:s')
            );

            $this->repositorio->insertar($alumno);

            header("Location: index.php?accion=correcto");
            exit;

        } catch (Exception $e) {
            $this->registrarError("GUARDAR", $e);

            $this->renderizar('alumnos/crear', [
                'error' => $e->getMessage(),
                'antiguos' => ['nombre' => $nombre, 'edad' => $edad]
            ]);
        }
    }

    // Validación
    function correcto()
    {
      $this->renderizar('Alumnos/Correcto');
    }

    // Renderizar: layout + vista
    function renderizar($vista, $datos = [])
    {
        extract($datos);

        $archivoVista = __DIR__ . '/../Vistas/' . $vista . '.php';
        if (!file_exists($archivoVista)) {
            echo "Vista no encontrada: " . $vista;
            return;
        }

        $vistaContenido = $archivoVista;
        require __DIR__ . '/../Vistas/layout.php';
    }

    // Log de errores
    function registrarError($contexto, $e)
    {
        $rutaLog = __DIR__ . '/../../storage/errores.log';
        $fecha = date('Y-m-d H:i:s');

        $linea = $fecha . " | " . $contexto . " | " . $e->getMessage()
               . " | " . $e->getFile() . " | " . $e->getLine() . "\n";

        file_put_contents($rutaLog, $linea, FILE_APPEND);
    }

    // Validación
    function validar($nombre, $email, $edad)
    {
        if (strlen($nombre) < 3) {
            throw new Exception("El nombre del alumno debe tener al menos 3 caracteres");
        }

        if ($edad === '' || !ctype_digit($edad)) {
            throw new Exception("La edad debe ser un número entero");
        }

        $edadNum = (int)$edad;
        if ($edadNum < 1 || $edadNum > 120) {
            throw new Exception("La edad debe estar entre 1 y 120");
        }
    }
}
?>