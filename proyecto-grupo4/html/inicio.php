<?php require __DIR__ . '/_cabecera.php'; ?>

    <h1>Bienvenido al Portal de Alquiler</h1>
    <p>Encuentra tu próxima vivienda o publica la tuya.</p>

    <?php if (!AuthController::estaLogueado()): ?>
        <p>
            <a href="index.php?pagina=registro">Crea una cuenta</a> como inquilino o propietario
            para empezar.
        </p>
    <?php endif; ?>

<?php require __DIR__ . '/_pie.php'; ?>
