<?php
require_once __DIR__ . '/../model/Usuario.php';

class AuthController
{

    public function registrar(): array
    {
        $nombre   = trim($_POST['nombre'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        $rol      = $_POST['rol'] ?? '';
        $telefono = trim($_POST['telefono'] ?? '');

        // --- Validación en servidor (la de JS es solo comodidad) ---
        if ($nombre === '' || $email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Todos los campos obligatorios deben rellenarse.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'El correo electrónico no es válido.'];
        }
        if (strlen($password) < 8) {
            return ['ok' => false, 'error' => 'La contraseña debe tener al menos 8 caracteres.'];
        }
        if ($password !== $password2) {
            return ['ok' => false, 'error' => 'Las contraseñas no coinciden.'];
        }
        if (!in_array($rol, ['inquilino', 'propietario'], true)) {
            return ['ok' => false, 'error' => 'Debes elegir un tipo de cuenta.'];
        }
        if (Usuario::existeEmail($email)) {
            return ['ok' => false, 'error' => 'Ya existe una cuenta con ese correo electrónico.'];
        }

        $idUsuario = Usuario::crear($nombre, $email, $password, $rol, $telefono ?: null);

        $this->iniciarSesion($idUsuario, $nombre, $rol);

        return ['ok' => true, 'error' => null];
    }

    public function login(): array
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Introduce tu correo y tu contraseña.'];
        }

        $usuario = Usuario::buscarPorEmail($email);

        if (!$usuario || !Usuario::verificarPassword($password, $usuario['password_hash'])) {
            return ['ok' => false, 'error' => 'Correo o contraseña incorrectos.'];
        }

        $this->iniciarSesion($usuario['id'], $usuario['nombre'], $usuario['rol']);

        return ['ok' => true, 'error' => null];
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    private function iniciarSesion(int $id, string $nombre, string $rol): void
    {
        // session_regenerate_id evita la fijación de sesión (session fixation)
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $id;
        $_SESSION['nombre']     = $nombre;
        $_SESSION['rol']        = $rol;
    }

    public static function estaLogueado(): bool
    {
        return isset($_SESSION['id_usuario']);
    }

    public static function requiereLogin(): void
    {
        if (!self::estaLogueado()) {
            header('Location: ../index.php?pagina=login');
            exit;
        }
    }
    
    public static function requiereRol(string $rol): void
    {
        self::requiereLogin();
        if ($_SESSION['rol'] !== $rol) {
            http_response_code(403);
            exit('No tienes permiso para acceder a esta página.');
        }
    }
}
