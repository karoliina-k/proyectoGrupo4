<?php

// Incorpora el archivo encargado de la conexión a MySQL
require_once __DIR__ . '/../conexion.php';

// Modelo encargado de gestionar los usuarios
class Usuario
{
    // Busca un usuario a partir de su correo electrónico
    public static function buscarPorEmail(string $email): ?array
    {
        // Obtiene la conexión PDO con la base de datos
        $db = Conexion::obtener();

        // Prepara la consulta utilizando un marcador de posición
        $stmt = $db->prepare('SELECT * FROM usuarios WHERE email = ?');

        // Ejecuta la consulta sustituyendo el marcador por el correo
        $stmt->execute([$email]);

        // Recupera el registro obtenido de la base de datos
        $resultado = $stmt->fetch();

        // Devuelve el usuario encontrado o null si no existe
        return $resultado ?: null;
    }

    // Busca un usuario mediante su identificador
    public static function buscarPorId(int $id): ?array
    {
        // Obtiene la conexión con la base de datos
        $db = Conexion::obtener();

        // Prepara la consulta de búsqueda por identificador
        $stmt = $db->prepare('SELECT * FROM usuarios WHERE id = ?');

        // Ejecuta la consulta con el identificador recibido
        $stmt->execute([$id]);

        // Recupera el registro encontrado
        $resultado = $stmt->fetch();

        // Devuelve el registro o null si el usuario no existe
        return $resultado ?: null;
    }

    // Comprueba si ya existe un usuario con el correo indicado
    public static function existeEmail(string $email): bool
    {
        // Devuelve true si la búsqueda encuentra un usuario
        return self::buscarPorEmail($email) !== null;
    }

    // Crea un nuevo usuario en la base de datos
    public static function crear(
        string $nombre,
        string $email,
        string $passwordPlano,
        string $rol,
        ?string $telefono = null
    ): int
    {
        // Obtiene la conexión PDO
        $db = Conexion::obtener();

        // Genera el hash de la contraseña antes de almacenarla
        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        // Prepara la consulta de inserción del nuevo usuario
        $stmt = $db->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, rol, telefono)
             VALUES (?, ?, ?, ?, ?)'
        );

        // Ejecuta la consulta con los datos del usuario
        // Se guarda el hash y no la contraseña original
        $stmt->execute([$nombre, $email, $hash, $rol, $telefono]);

        // Recupera el identificador del usuario recién creado
        // Se convierte el resultado a un número entero
        return (int) $db->lastInsertId();
    }

    // Comprueba si la contraseña introducida es correcta
    public static function verificarPassword(
        string $passwordPlano,
        string $hashGuardado
    ): bool
    {
        // Compara la contraseña introducida con el hash almacenado
        // Devuelve true si es correcta o false si no coincide
        return password_verify($passwordPlano, $hashGuardado);
    }
}