<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Alquiler</title>
    <link rel="stylesheet" href="estilos/estilos.css">
</head>
<body>
    <header class="cabecera">
        <a href="index.php" class="logo">Portal Alquiler</a>
        <nav>
            <?php if (AuthController::estaLogueado()): ?>
                <span>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                <?php if ($_SESSION['rol'] === 'propietario'): ?>
                    <a href="index.php?pagina=mis-anuncios">Mis anuncios</a>
                <?php endif; ?>
                <a href="index.php?pagina=logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="index.php?pagina=login">Iniciar sesión</a>
                <a href="index.php?pagina=registro">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="contenido">
