<?php

session_start();

require_once __DIR__ . '/php/conexion.php';
require_once __DIR__ . '/php/controller/AuthController.php';
require_once __DIR__ . '/php/controller/ViviendaController.php';

$paginasValidas = [
    'inicio', 'login', 'registro', 'logout',
    'mis-anuncios', 'publicar-vivienda', 'editar-vivienda', 'borrar-vivienda',
];

$pagina = $_GET['pagina'] ?? 'inicio';
if (!in_array($pagina, $paginasValidas, true)) {
    http_response_code(404);
    exit('Página no encontrada.');
}

if ($pagina === 'logout') {
    (new AuthController())->logout();
    header('Location: index.php?pagina=login');
    exit;
}

if ($pagina === 'borrar-vivienda') {
    AuthController::requiereRol('propietario');
    $id = (int) ($_GET['id'] ?? 0);
    (new ViviendaController())->borrar($id);
    header('Location: index.php?pagina=mis-anuncios');
    exit;
}

switch ($pagina) {
    case 'login':
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = (new AuthController())->login();
            if ($resultado['ok']) {
                header('Location: index.php?pagina=mis-anuncios');
                exit;
            }
            $error = $resultado['error'];
        }
        require __DIR__ . '/html/login.php';
        break;

    case 'registro':
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = (new AuthController())->registrar();
            if ($resultado['ok']) {
                header('Location: index.php?pagina=mis-anuncios');
                exit;
            }
            $error = $resultado['error'];
        }
        require __DIR__ . '/html/registro.php';
        break;

    case 'mis-anuncios':
        AuthController::requiereRol('propietario');
        $viviendas = Vivienda::listarPorPropietario($_SESSION['id_usuario']);
        require __DIR__ . '/html/mis-anuncios.php';
        break;

    case 'publicar-vivienda':
        AuthController::requiereRol('propietario');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = (new ViviendaController())->publicar();
            if ($resultado['ok'] && $resultado['error'] === null) {
                header('Location: index.php?pagina=mis-anuncios');
                exit;
            }
            $error = $resultado['error'];
        }
        require __DIR__ . '/html/publicar-vivienda.php';
        break;

    case 'editar-vivienda':
        AuthController::requiereRol('propietario');
        $id = (int) ($_GET['id'] ?? 0);
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = (new ViviendaController())->editar($id);
            if (!$resultado['ok']) {
                $error = $resultado['error'];
            } elseif ($resultado['error'] !== null) {
                $error = $resultado['error']; // fallo solo en las fotos
            } else {
                header('Location: index.php?pagina=mis-anuncios');
                exit;
            }
        }
        $vivienda = Vivienda::buscarPorId($id);
        require __DIR__ . '/html/editar-vivienda.php';
        break;

    default: // inicio
        require __DIR__ . '/html/inicio.php';
        break;
}
