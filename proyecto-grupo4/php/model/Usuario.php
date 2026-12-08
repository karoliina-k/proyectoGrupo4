<?php
require_once __DIR__ . '/../conexion.php';
class Usuario
{
    public static function buscarPorEmail(string $email): ?array
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public static function buscarPorId(int $id): ?array
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare('SELECT * FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public static function existeEmail(string $email): bool
    {
        return self::buscarPorEmail($email) !== null;
    }

    public static function crear(string $nombre, string $email, string $passwordPlano, string $rol, ?string $telefono = null): int
    {
        $db = Conexion::obtener();

        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, rol, telefono)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$nombre, $email, $hash, $rol, $telefono]);

        return (int) $db->lastInsertId();
    }

    public static function verificarPassword(string $passwordPlano, string $hashGuardado): bool
    {
        return password_verify($passwordPlano, $hashGuardado);
    }
}
