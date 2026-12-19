<?php

// Inicia o recupera la sesión del usuario
session_start();

// Incorpora la clase de conexión con la base de datos
require_once __DIR__ . '/php/conexion.php';

// Incorpora el controlador de autenticación y sesiones
require_once __DIR__ . '/php/controller/AuthController.php';

// Incorpora el controlador encargado de gestionar las viviendas
require_once __DIR__ . '/php/controller/ViviendaController.php';

// Comprueba si la sesión del usuario ha superado los 30 minutos
// Si ha caducado, cierra la sesión y redirige al formulario de acceso
AuthController::comprobarCaducidad();

// Lista de páginas disponibles en la aplicación
$paginasValidas = [
    'inicio', 'login', 'registro', 'logout',
    'mis-anuncios', 'publicar-vivienda', 'editar-vivienda',
    'borrar-vivienda', 'buscar-vivienda', 'detalle-vivienda',
    'recuperar-password', 'restablecer-password',
    'confirmar-registro',
];

// Obtiene la página solicitada
$pagina = $_GET['pagina'] ?? 'inicio';

// Comprueba si la página solicitada está permitida
if (!in_array($pagina, $paginasValidas, true)) {
    http_response_code(404);
    exit('Página no encontrada.');
}


// CIERRE DE SESIÓN

if ($pagina === 'logout') {
    (new AuthController())->logout();

    header('Location: index.php?pagina=login');
    exit;
}


// ELIMINACIÓN DE UNA VIVIENDA

if ($pagina === 'borrar-vivienda') {
    AuthController::requiereRol('propietario');

    $id = (int) ($_GET['id'] ?? 0);

    (new ViviendaController())->borrar($id);

    header('Location: index.php?pagina=mis-anuncios');
    exit;
}


// CONTROLADOR PRINCIPAL DE RUTAS

switch ($pagina) {

    // INICIO DE SESIÓN

    case 'login':
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $resultado = (new AuthController())->login();

            if ($resultado['ok']) {

                // Redirección según el tipo de usuario
                if ($_SESSION['rol'] === 'propietario') {
                    header('Location: index.php?pagina=mis-anuncios');
                } else {
                    header('Location: index.php?pagina=buscar-vivienda');
                }

                exit;
            }

            $error = $resultado['error'];
        }

        require __DIR__ . '/html/login.php';
        break;


    // REGISTRO DE USUARIOS

    case 'registro':
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $resultado = (new AuthController())->registrar();

            if ($resultado['ok']) {

                // Guarda en la sesión que el registro se ha completado
                $_SESSION['registro_confirmado'] = true;

                // Redirige a la página de confirmación
                header('Location: index.php?pagina=confirmar-registro');
                exit;
            }

            $error = $resultado['error'];
        }

        require __DIR__ . '/html/registro.php';
        break;


    // CONFIRMACIÓN DEL REGISTRO

    case 'confirmar-registro':

        // Comprueba que el usuario haya iniciado sesión
        AuthController::requiereLogin();

        // Establece el destino según el rol del usuario
        if ($_SESSION['rol'] === 'propietario') {
            $destino = 'index.php?pagina=mis-anuncios';
        } else {
            $destino = 'index.php?pagina=buscar-vivienda';
        }

        // Comprueba que el usuario acaba de completar el registro
        if (empty($_SESSION['registro_confirmado'])) {

            // Si no viene del registro, continúa a su apartado
            header('Location: ' . $destino);
            exit;
        }

        // Elimina el indicador para mostrar la confirmación una sola vez
        unset($_SESSION['registro_confirmado']);

        // Muestra la confirmación del registro
        require __DIR__ . '/html/confirmar-registro.php';
        break;


    // SOLICITUD DE RECUPERACIÓN DE CONTRASEÑA

    case 'recuperar-password':

        require_once __DIR__ . '/php/controller/RecuperacionController.php';

        $error = null;
        $mensaje = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Obtiene el correo introducido por el usuario
            $email = filter_input(INPUT_POST, 'email') ?: '';

            // Solicita la recuperación mediante el controlador
            $resultado = (new RecuperacionController())->solicitar($email);

            if ($resultado['ok']) {
                $mensaje = $resultado['mensaje'];
            } else {
                $error = $resultado['error'];
            }
        }

        require __DIR__ . '/html/recuperar-password.php';
        break;


    // RESTABLECIMIENTO DE CONTRASEÑA

    case 'restablecer-password':

        require_once __DIR__ . '/php/controller/RecuperacionController.php';

        // Evita almacenar la página o transmitir la dirección del enlace
        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');

        $error = null;
        $mensaje = null;

        $controlador = new RecuperacionController();

        // Obtiene el token desde el enlace o desde el formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = filter_input(INPUT_POST, 'token') ?: '';
        } else {
            $token = filter_input(INPUT_GET, 'token') ?: '';
        }

        // Comprueba la validez y caducidad del token
        $tokenValido = $controlador->tokenValido($token);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValido) {

            $password = filter_input(INPUT_POST, 'password') ?: '';
            $password2 = filter_input(INPUT_POST, 'password2') ?: '';

            // Solicita el cambio de contraseña
            $resultado = $controlador->restablecer(
                $token,
                $password,
                $password2
            );

            if ($resultado['ok']) {
                $mensaje = $resultado['mensaje'];
                $tokenValido = false;
            } else {
                $error = $resultado['error'];
            }
        }

        require __DIR__ . '/html/restablecer-password.php';
        break;


    // BÚSQUEDA DE VIVIENDAS POR PARTE DEL INQUILINO

        // Búsqueda de viviendas por parte del inquilino

    case 'buscar-vivienda':

        // Comprueba que el usuario tiene el rol de inquilino
        AuthController::requiereRol('inquilino');

        // Inicializa el mensaje de error
        $error = null;

        // Recupera los filtros introducidos en el formulario
        $filtros = [
            'ciudad' => filter_input(INPUT_GET, 'ciudad') ?? '',
            'tipo' => filter_input(INPUT_GET, 'tipo') ?? '',
            'precio_min' => filter_input(INPUT_GET, 'precio_min') ?? '',
            'precio_max' => filter_input(INPUT_GET, 'precio_max') ?? '',
        ];

        // Comprueba que el precio mínimo es válido
        if ($filtros['precio_min'] !== '' &&
            (!is_numeric($filtros['precio_min']) ||
             $filtros['precio_min'] < 0)) {

            $error = 'El precio mínimo no es válido.';

        // Comprueba que el precio máximo es válido
        } elseif ($filtros['precio_max'] !== '' &&
            (!is_numeric($filtros['precio_max']) ||
             $filtros['precio_max'] < 0)) {

            $error = 'El precio máximo no es válido.';

        // Comprueba que el precio mínimo no supera al máximo
        } elseif ($filtros['precio_min'] !== '' &&
                  $filtros['precio_max'] !== '' &&
                  (float) $filtros['precio_min'] >
                  (float) $filtros['precio_max']) {

            $error = 'El precio mínimo no puede superar al precio máximo.';
        }

        // Inicializa la lista de viviendas
        $viviendas = [];

        // Ejecuta la búsqueda si no existen errores
        if ($error === null) {
            $viviendas = Vivienda::listarDisponibles($filtros);
        }

        // Carga la vista de búsqueda de viviendas
        require __DIR__ . '/html/buscar-vivienda.php';

        break;
    // CONSULTA DEL DETALLE DE UNA VIVIENDA DISPONIBLE

    case 'detalle-vivienda':

        AuthController::requiereRol('inquilino');

        $id = (int) ($_GET['id'] ?? 0);

        $vivienda = Vivienda::buscarPorId($id);

        if (!$vivienda || !$vivienda['disponible']) {
            http_response_code(404);
            exit('Vivienda no disponible.');
        }

        $fotos = Vivienda::listarFotos($id);

        require __DIR__ . '/html/detalle-vivienda.php';
        break;


    // CONSULTA DE LOS ANUNCIOS DEL PROPIETARIO

    case 'mis-anuncios':

        AuthController::requiereRol('propietario');

        $viviendas = Vivienda::listarPorPropietario(
            $_SESSION['id_usuario']
        );

        require __DIR__ . '/html/mis-anuncios.php';
        break;


    // PUBLICACIÓN DE VIVIENDAS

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


    // EDICIÓN DE VIVIENDAS

    case 'editar-vivienda':

        AuthController::requiereRol('propietario');

        $id = (int) ($_GET['id'] ?? 0);
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $resultado = (new ViviendaController())->editar($id);

            if (!$resultado['ok']) {
                $error = $resultado['error'];

            } elseif ($resultado['error'] !== null) {

                // Error únicamente en las fotografías
                $error = $resultado['error'];

            } else {

                header('Location: index.php?pagina=mis-anuncios');
                exit;
            }
        }

        $vivienda = Vivienda::buscarPorId($id);

        require __DIR__ . '/html/editar-vivienda.php';
        break;


    // PÁGINA DE INICIO

    default:

        require __DIR__ . '/html/inicio.php';
        break;
}