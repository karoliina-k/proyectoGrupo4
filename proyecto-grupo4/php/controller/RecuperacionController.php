<?php

// Incorpora los modelos necesarios
require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/RecuperacionPassword.php';

// Incorpora las dependencias instaladas mediante Composer
require_once __DIR__ . '/../../vendor/autoload.php';

// Importa la clase PHPMailer
use PHPMailer\PHPMailer\PHPMailer;

// Controlador encargado de recuperar y restablecer contraseñas
class RecuperacionController
{

    // SOLICITUD DE RECUPERACIÓN DE CONTRASEÑA

    public function solicitar(string $email): array
    {
        // Elimina los espacios iniciales y finales del correo
        $email = trim($email);

        // Comprueba que el correo electrónico sea válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok' => false,
                'error' => 'Introduce un correo electrónico válido.'
            ];
        }

        // Mensaje común para usuarios registrados y no registrados
        $mensaje = 'Si el correo electrónico está registrado, recibirás un enlace para recuperar tu contraseña.';

        try {

            // Se busca el usuario mediante su correo electrónico
            $usuario = Usuario::buscarPorEmail($email);

            // Comprueba si existe el usuario
            if ($usuario) {

                // Se genera un token aleatorio de 64 caracteres
                $token = bin2hex(random_bytes(32));

                // Se genera el hash del token mediante SHA-256
                // Se almacena el hash y no el token original
                $tokenHash = hash('sha256', $token);

                // Se establece una caducidad de 30 minutos
                // 1800 segundos equivalen a 30 minutos
                $fechaExpiracion = date(
                    'Y-m-d H:i:s',
                    time() + 1800
                );

                // Se guarda el token en la base de datos
                $guardado = RecuperacionPassword::guardar(
                    (int) $usuario['id'],
                    $tokenHash,
                    $fechaExpiracion
                );

                // Comprueba si el token se ha guardado correctamente
                if ($guardado) {

                    // Se construye el enlace de recuperación
                    // Dirección correspondiente al entorno local
                    $enlace = 'https://localhost/app_Inmobiliaria_Samuel/proyecto-grupo4/index.php?pagina=restablecer-password&token='
                        . urlencode($token);

                    // Se crea una instancia de PHPMailer
                    $mail = new PHPMailer(true);

                    // En el entorno local se utiliza MailToDisk
                    $mail->isMail();

                    // Establece la codificación de caracteres
                    $mail->CharSet = 'UTF-8';

                    // Establece el remitente del correo
                    $mail->setFrom(
                        'no-reply@example.com',
                        'Portal Alquiler'
                    );

                    // Establece el destinatario
                    $mail->addAddress($email);

                    // Establece el asunto del correo
                    $mail->Subject = 'Recuperación de contraseña';

                    // Construye el contenido del mensaje
                    $mail->Body =
                        "Has solicitado recuperar tu contraseña.\n\n"
                        . "Accede al siguiente enlace:\n"
                        . $enlace . "\n\n"
                        . "El enlace caduca en 30 minutos.\n\n"
                        . "Si no has solicitado este cambio, ignora este mensaje.";

                    // Envía el correo mediante el sistema configurado
                    $mail->send();
                }
            }

        } catch (\Exception $e) {

            // Se registra el error sin mostrar información interna
            error_log('Error en la recuperación de contraseña.');
        }

        // Devuelve el mensaje común de recuperación
        return [
            'ok' => true,
            'mensaje' => $mensaje
        ];
    }


    // VALIDACIÓN DEL TOKEN

    public function tokenValido(string $token): bool
    {
        // Comprueba que el token tenga 64 caracteres hexadecimales
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return false;
        }

        // Genera el hash del token recibido
        $tokenHash = hash('sha256', $token);

        // Comprueba que el token exista y no haya caducado
        return RecuperacionPassword::buscarToken($tokenHash) !== null;
    }


    // RESTABLECIMIENTO DE LA CONTRASEÑA

    public function restablecer(
        string $token,
        string $password,
        string $password2
    ): array {

        // Comprueba que el token sea válido
        if (!$this->tokenValido($token)) {
            return [
                'ok' => false,
                'error' => 'El enlace no es válido o ha caducado.'
            ];
        }

        // Comprueba los requisitos establecidos para la nueva contraseña
        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            return [
                'ok' => false,
                'error' => 'La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula y un número.'
            ];
        }

        // Comprueba que las contraseñas coincidan
        if ($password !== $password2) {
            return [
                'ok' => false,
                'error' => 'Las contraseñas no coinciden.'
            ];
        }

        // Genera el hash de la nueva contraseña
        $nuevoHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Genera el hash del token para localizarlo en MySQL
        $tokenHash = hash('sha256', $token);

        // Actualiza la contraseña e invalida los tokens del usuario
        $actualizado = RecuperacionPassword::restablecer(
            $tokenHash,
            $nuevoHash
        );

        // Comprueba si la actualización ha sido satisfactoria
        if (!$actualizado) {
            return [
                'ok' => false,
                'error' => 'No se ha podido restablecer la contraseña.'
            ];
        }

        // Devuelve el mensaje de confirmación
        return [
            'ok' => true,
            'mensaje' => 'La contraseña se ha actualizado correctamente.'
        ];
    }
}