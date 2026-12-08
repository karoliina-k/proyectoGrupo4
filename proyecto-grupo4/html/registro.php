<?php require __DIR__ . '/_cabecera.php'; ?>

    <h1>Crear cuenta</h1>

    <?php if ($error !== null): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=registro" class="formulario" id="form-registro" novalidate>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>

        <label for="telefono">Teléfono (opcional)</label>
        <input type="tel" id="telefono" name="telefono">

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="password2">Repite la contraseña</label>
        <input type="password" id="password2" name="password2" minlength="8" required>

        <fieldset>
            <legend>Tipo de cuenta</legend>
            <label><input type="radio" name="rol" value="inquilino" required> Inquilino (busco vivienda)</label>
            <label><input type="radio" name="rol" value="propietario"> Propietario (publico viviendas)</label>
        </fieldset>

        <button type="submit">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="index.php?pagina=login">Inicia sesión</a>.</p>

<?php require __DIR__ . '/_pie.php'; ?>
