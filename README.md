# Aplicación Inmobiliaria — Módulo de autenticación

## Descripción

Módulo de autenticación desarrollado para el proyecto intermodular de DAW de una aplicación web de alquiler de viviendas y habitaciones.

Actualmente incluye registro de usuarios, inicio y cierre de sesión y restablecimiento de contraseñas mediante tokens.

El envío del correo de recuperación está pendiente de configurar y probar mediante un servicio SMTP.

## Requisitos

- XAMPP con Apache, PHP y MySQL/MariaDB.
- Composer.
- PHPMailer, instalado mediante Composer.

## Instalación y configuración

1. Copiar el proyecto en la carpeta `htdocs` de XAMPP, con el nombre `app_Inmobiliaria`.
2. Iniciar Apache y MySQL desde XAMPP.
3. Abrir phpMyAdmin, crear una base de datos llamada `inmobiliaria` e importar `database/schema.sql`.
4. Copiar `config.ini.example` como `config.ini` y adaptar los datos de conexión a MySQL.
5. Abrir una terminal en la carpeta del proyecto y ejecutar:

   `composer install`

6. Acceder desde el navegador a:

   `http://localhost/app_Inmobiliaria/`

## Funcionalidades comprobadas

- Registro de usuarios.
- Inicio de sesión con contraseñas almacenadas mediante `password_hash()` y verificadas con `password_verify()`.
- Cierre de sesión.
- Protección del acceso a `index.php` cuando no existe una sesión válida.
- Restablecimiento de contraseña mediante un token temporal, probado localmente.

## Funcionalidades pendientes

- Configuración y prueba del envío de correos electrónicos mediante SMTP.
- Integración definitiva con los demás módulos de la aplicación inmobiliaria.

## Notas

El archivo `config.ini` contiene la configuración local y no se incluye en GitHub.

La carpeta `vendor/` tampoco se incluye. Las dependencias se instalan mediante `composer install`.

El script `database/schema.sql` contiene la estructura de las tablas, pero no registros de usuarios. Para probar el inicio de sesión es necesario registrar primero un usuario.

El enlace de recuperación utiliza `localhost` y, por tanto, solo funciona desde el entorno local correspondiente.