CREATE DATABASE IF NOT EXISTS portal_alquiler
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE portal_alquiler;

CREATE TABLE usuarios (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(80)  NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    rol             ENUM('inquilino', 'propietario') NOT NULL,
    telefono        VARCHAR(20)  NULL,
    fecha_registro  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE viviendas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_propietario  INT UNSIGNED NOT NULL,
    titulo          VARCHAR(120) NOT NULL,
    descripcion     TEXT         NOT NULL,
    tipo            ENUM('piso', 'habitacion') NOT NULL,
    ciudad          VARCHAR(80)  NOT NULL,
    direccion       VARCHAR(150) NULL,
    precio_mes      DECIMAL(8,2) NOT NULL,
    metros          SMALLINT UNSIGNED NULL,
    num_habitaciones TINYINT UNSIGNED NULL,   -- solo aplica si tipo = 'piso'
    disponible      TINYINT(1)   NOT NULL DEFAULT 1,
    fecha_publicacion DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_vivienda_propietario
        FOREIGN KEY (id_propietario) REFERENCES usuarios(id)
        ON DELETE CASCADE,

    INDEX idx_ciudad (ciudad),
    INDEX idx_tipo (tipo),
    INDEX idx_disponible (disponible)
) ENGINE=InnoDB;

CREATE TABLE fotos_vivienda (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_vivienda     INT UNSIGNED NOT NULL,
    nombre_archivo  VARCHAR(255) NOT NULL,   -- nombre generado al subir, no el original
    orden           TINYINT UNSIGNED NOT NULL DEFAULT 0,

    CONSTRAINT fk_foto_vivienda
        FOREIGN KEY (id_vivienda) REFERENCES viviendas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE solicitudes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_vivienda     INT UNSIGNED NOT NULL,
    id_inquilino    INT UNSIGNED NOT NULL,
    mensaje         TEXT NOT NULL,
    fecha_entrada   DATE NOT NULL,
    estado          ENUM('pendiente', 'aceptada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    fecha_solicitud DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_solicitud_vivienda
        FOREIGN KEY (id_vivienda) REFERENCES viviendas(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_solicitud_inquilino
        FOREIGN KEY (id_inquilino) REFERENCES usuarios(id)
        ON DELETE CASCADE,
    UNIQUE KEY uq_solicitud_unica (id_vivienda, id_inquilino)
) ENGINE=InnoDB;

-- Tabla para la recuperación de contraseñas

CREATE TABLE IF NOT EXISTS recuperacion_password (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    fecha_expiracion DATETIME NOT NULL,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
