<?php

require_once __DIR__ . '/../conexion.php';

class RecuperacionPassword
{
    // Guardamos el hash del token y su fecha de caducidad

    public static function guardar(
        int $idUsuario,
        string $tokenHash,
        string $fechaExpiracion
    ): bool {
        $db = Conexion::obtener();

        $stmt = $db->prepare(
            'INSERT INTO recuperacion_password
            (id_usuario, token_hash, fecha_expiracion)
            VALUES (?, ?, ?)'
        );

        return $stmt->execute([
            $idUsuario,
            $tokenHash,
            $fechaExpiracion
        ]);
    }

    // Buscamos un token válido que todavía no haya caducado

    public static function buscarToken(string $tokenHash): ?array
    {
        $db = Conexion::obtener();

        $stmt = $db->prepare(
            'SELECT id_usuario FROM recuperacion_password
            WHERE token_hash = ? AND fecha_expiracion > NOW()'
        );

        $stmt->execute([$tokenHash]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    // Actualizamos la contraseña e invalidamos los tokens
    // del usuario mediante una transacción

    public static function restablecer(
        string $tokenHash,
        string $nuevoHash
    ): bool {
        $db = Conexion::obtener();

        try {

            $db->beginTransaction();

            $stmt = $db->prepare(
                'SELECT id_usuario FROM recuperacion_password
                WHERE token_hash = ?
                AND fecha_expiracion > NOW()
                FOR UPDATE'
            );

            $stmt->execute([$tokenHash]);

            $resultado = $stmt->fetch();

            if (!$resultado) {
                $db->rollBack();
                return false;
            }

            $idUsuario = $resultado['id_usuario'];

            $stmt = $db->prepare(
                'UPDATE usuarios SET password_hash = ?
                WHERE id = ?'
            );

            $stmt->execute([$nuevoHash, $idUsuario]);

            $stmt = $db->prepare(
                'DELETE FROM recuperacion_password
                WHERE id_usuario = ?'
            );

            $stmt->execute([$idUsuario]);

            $db->commit();

            return true;

        } catch (PDOException $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Error al restablecer la contraseña.');

            return false;
        }
    }
}