<?php
require_once __DIR__ . '/../Modelos/Alumno.php';

class AlumnoController {
    
    private $modelo;

    public function __construct() {
        $this->modelo = new Alumno();
    }

    public function listar() {
        $alumnos = $this->modelo->obtenerTodos();
        require_once __DIR__ . '/../Vistas/listado.php';
    }

    public function mostrarFormulario() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            echo "Ese ID no vale :)";
            return;
        }

        $id = $_GET['id'];
        $alumno = $this->modelo->obtenerPorId($id);
        if (!$alumno) {
            echo "No se donde esta ese alumno :(";
            return;
        }
        require_once __DIR__ . '/../Vistas/formulario.php';
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit;
        }

        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $edad = trim($_POST['edad']);
        if (empty($nombre) || !is_numeric($edad)) {
            echo "Tu alumno tiene que tener un nombre -_- y su edad no puede llevar letras >:(";
            return;
        }

        $exito = $this->modelo->actualizar($id, $nombre, $email, $edad);
        if ($exito) {
            header("Location: index.php?accion=listar&mensaje=actualizado");
        } else {
            echo "Algo a ido mal , mira los errores.log";
        }
    }
}