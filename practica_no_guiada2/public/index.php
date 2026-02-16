<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/Controladores/AlumnoController.php';

$controlador = new AlumnoController();

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

switch ($accion) {
    case 'listar':
        $controlador->listar();
        break;
    case 'editar':
        $controlador->mostrarFormulario();
        break;
    case 'actualizar':
        $controlador->actualizar();
        break;
    default:
        echo "Esa funcion no existe :(";
        break;
}