<?php require __DIR__ . '/_cabecera.php'; ?>

    <h1>Iniciar sesión</h1>

    <?php if ($error !== null): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=login" class="formulario" novalidate>
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="index.php?pagina=registro">Regístrate aquí</a>.</p>

<?php require __DIR__ . '/_pie.php'; ?>
