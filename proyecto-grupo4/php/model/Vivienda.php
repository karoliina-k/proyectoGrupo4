<?php
require_once __DIR__ . '/../conexion.php';
class Vivienda
{
    public static function buscarPorId(int $id): ?array
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare('SELECT * FROM viviendas WHERE id = ?');
        $stmt->execute([$id]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public static function listarPorPropietario(int $idPropietario): array
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare(
            'SELECT * FROM viviendas WHERE id_propietario = ? ORDER BY fecha_publicacion DESC'
        );
        $stmt->execute([$idPropietario]);
        return $stmt->fetchAll();
    }

    public static function listarDisponibles(array $filtros = []): array
    {
        $db = Conexion::obtener();

        $condiciones = ['disponible = 1'];
        $parametros  = [];

        if (!empty($filtros['ciudad'])) {
            $condiciones[] = 'ciudad LIKE ?';
            $parametros[]  = '%' . $filtros['ciudad'] . '%';
        }
        if (!empty($filtros['tipo'])) {
            $condiciones[] = 'tipo = ?';
            $parametros[]  = $filtros['tipo'];
        }
        if (!empty($filtros['precio_max'])) {
            $condiciones[] = 'precio_mes <= ?';
            $parametros[]  = $filtros['precio_max'];
        }

        $sql = 'SELECT * FROM viviendas WHERE ' . implode(' AND ', $condiciones)
             . ' ORDER BY fecha_publicacion DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public static function crear(array $datos): int
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare(
            'INSERT INTO viviendas
                (id_propietario, titulo, descripcion, tipo, ciudad, direccion,
                 precio_mes, metros, num_habitaciones)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $datos['id_propietario'],
            $datos['titulo'],
            $datos['descripcion'],
            $datos['tipo'],
            $datos['ciudad'],
            $datos['direccion'] ?? null,
            $datos['precio_mes'],
            $datos['metros'] ?? null,
            $datos['num_habitaciones'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function actualizar(int $id, array $datos): void
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare(
            'UPDATE viviendas
             SET titulo = ?, descripcion = ?, tipo = ?, ciudad = ?, direccion = ?,
                 precio_mes = ?, metros = ?, num_habitaciones = ?, disponible = ?
             WHERE id = ? AND id_propietario = ?'
        );
        $stmt->execute([
            $datos['titulo'],
            $datos['descripcion'],
            $datos['tipo'],
            $datos['ciudad'],
            $datos['direccion'] ?? null,
            $datos['precio_mes'],
            $datos['metros'] ?? null,
            $datos['num_habitaciones'] ?? null,
            $datos['disponible'] ?? 1,
            $id,
            $datos['id_propietario'], // seguridad: solo el dueño puede editar su anuncio
        ]);
    }

    public static function borrar(int $id, int $idPropietario): void
    {
        $db = Conexion::obtener();
        // El filtro por id_propietario evita que alguien borre un anuncio ajeno
        // manipulando el id en la URL.
        $stmt = $db->prepare('DELETE FROM viviendas WHERE id = ? AND id_propietario = ?');
        $stmt->execute([$id, $idPropietario]);
    }

    public static function agregarFoto(int $idVivienda, string $nombreArchivo, int $orden = 0): void
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare(
            'INSERT INTO fotos_vivienda (id_vivienda, nombre_archivo, orden) VALUES (?, ?, ?)'
        );
        $stmt->execute([$idVivienda, $nombreArchivo, $orden]);
    }

    public static function listarFotos(int $idVivienda): array
    {
        $db = Conexion::obtener();
        $stmt = $db->prepare(
            'SELECT * FROM fotos_vivienda WHERE id_vivienda = ? ORDER BY orden ASC'
        );
        $stmt->execute([$idVivienda]);
        return $stmt->fetchAll();
    }
}
