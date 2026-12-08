<?php
require_once __DIR__ . '/../model/Vivienda.php';
require_once __DIR__ . '/AuthController.php';


class ViviendaController
{

    private const CARPETA_UPLOADS = __DIR__ . '/../../imagenes/uploads/';

    private const TIPOS_PERMITIDOS = ['image/jpeg', 'image/png', 'image/webp'];
    private const TAMANO_MAXIMO    = 5 * 1024 * 1024; // 5 MB

    public function publicar(): array
    {
        $datos = $this->leerYValidarFormulario();
        if ($datos['error'] !== null) {
            return ['ok' => false, 'error' => $datos['error'], 'id' => null];
        }

        $datos['datos']['id_propietario'] = $_SESSION['id_usuario'];
        $idVivienda = Vivienda::crear($datos['datos']);

        $errorFotos = $this->subirFotos($idVivienda);
        if ($errorFotos !== null) {
            return ['ok' => true, 'error' => $errorFotos, 'id' => $idVivienda];
        }

        return ['ok' => true, 'error' => null, 'id' => $idVivienda];
    }

    public function editar(int $idVivienda): array
    {
        $vivienda = Vivienda::buscarPorId($idVivienda);

        if (!$vivienda || (int) $vivienda['id_propietario'] !== (int) $_SESSION['id_usuario']) {
            return ['ok' => false, 'error' => 'Esta vivienda no existe o no te pertenece.'];
        }

        $datos = $this->leerYValidarFormulario();
        if ($datos['error'] !== null) {
            return ['ok' => false, 'error' => $datos['error']];
        }

        $datos['datos']['id_propietario'] = $_SESSION['id_usuario'];
        $datos['datos']['disponible']     = isset($_POST['disponible']) ? 1 : 0;
        Vivienda::actualizar($idVivienda, $datos['datos']);

        $errorFotos = $this->subirFotos($idVivienda);

        return ['ok' => true, 'error' => $errorFotos];
    }

    public function borrar(int $idVivienda): bool
    {
        Vivienda::borrar($idVivienda, $_SESSION['id_usuario']);
        return true;
    }

    private function leerYValidarFormulario(): array
    {
        $titulo      = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $tipo        = $_POST['tipo'] ?? '';
        $ciudad      = trim($_POST['ciudad'] ?? '');
        $direccion   = trim($_POST['direccion'] ?? '');
        $precioMes   = $_POST['precio_mes'] ?? '';
        $metros      = $_POST['metros'] ?? '';
        $numHab      = $_POST['num_habitaciones'] ?? '';

        if ($titulo === '' || $descripcion === '' || $ciudad === '' || $precioMes === '') {
            return ['datos' => null, 'error' => 'Faltan campos obligatorios.'];
        }
        if (!in_array($tipo, ['piso', 'habitacion'], true)) {
            return ['datos' => null, 'error' => 'El tipo de anuncio no es válido.'];
        }
        if (!is_numeric($precioMes) || (float) $precioMes <= 0) {
            return ['datos' => null, 'error' => 'El precio debe ser un número mayor que 0.'];
        }

        return [
            'datos' => [
                'titulo'           => $titulo,
                'descripcion'      => $descripcion,
                'tipo'             => $tipo,
                'ciudad'           => $ciudad,
                'direccion'        => $direccion ?: null,
                'precio_mes'       => (float) $precioMes,
                'metros'           => $metros !== '' ? (int) $metros : null,
                'num_habitaciones' => $numHab !== '' ? (int) $numHab : null,
            ],
            'error' => null,
        ];
    }

    private function subirFotos(int $idVivienda): ?string
    {
        if (empty($_FILES['fotos']) || empty($_FILES['fotos']['name'][0])) {
            return null; // es válido no subir fotos en una edición
        }

        if (!is_dir(self::CARPETA_UPLOADS)) {
            mkdir(self::CARPETA_UPLOADS, 0755, true);
        }

        $errores = [];
        $orden   = count(Vivienda::listarFotos($idVivienda));

        $archivos = $_FILES['fotos'];
        $total = count($archivos['name']);

        for ($i = 0; $i < $total; $i++) {
            if ($archivos['error'][$i] !== UPLOAD_ERR_OK) {
                continue; // input vacío o fallo de subida; se ignora
            }

            $tmpPath = $archivos['tmp_name'][$i];
            $tamano  = $archivos['size'][$i];

            if ($tamano > self::TAMANO_MAXIMO) {
                $errores[] = 'Una foto supera el tamaño máximo de 5 MB.';
                continue;
            }

            $tipoReal = mime_content_type($tmpPath);
            if (!in_array($tipoReal, self::TIPOS_PERMITIDOS, true)) {
                $errores[] = 'Solo se permiten imágenes JPG, PNG o WEBP.';
                continue;
            }

            $extension = match ($tipoReal) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            };

            $nombreNuevo = bin2hex(random_bytes(16)) . '.' . $extension;
            $destino     = self::CARPETA_UPLOADS . $nombreNuevo;

            if (move_uploaded_file($tmpPath, $destino)) {
                Vivienda::agregarFoto($idVivienda, $nombreNuevo, $orden);
                $orden++;
            } else {
                $errores[] = 'No se pudo guardar una de las fotos.';
            }
        }

        return empty($errores) ? null : implode(' ', array_unique($errores));
    }
}
