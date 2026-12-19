<?php require __DIR__ . '/_cabecera.php'; ?>

<h1>Restablecer contraseña</h1>

<!-- Se muestran los mensajes de error -->
<?php if ($error !== null): ?>

    <p class="mensaje-error">
        <?= htmlspecialchars($error) ?>
    </p>

<?php endif; ?>

<?php if ($mensaje !== null): ?>

    <!-- Confirmación del cambio de contraseña -->
    <p><?= htmlspecialchars($mensaje) ?></p>

<?php elseif ($tokenValido): ?>

    <p>Introduce tu nueva contraseña.</p>

    <!-- Formulario para establecer una nueva contraseña -->
    <form method="POST"
          action="index.php?pagina=restablecer-password"
          class="formulario"
          id="form-restablecer">

        <!-- Se conserva el token durante el envío del formulario -->
        <input type="hidden" name="token"
               value="<?= htmlspecialchars($token) ?>">

        <!-- Nueva contraseña -->
        <label for="password">
            Nueva contraseña
            <span class="asterisco-obligatorio">*</span>
        </label>

        <input type="password"
               id="password"
               name="password"
               minlength="8"
               autocomplete="new-password"
               aria-describedby="requisitos-password"
               required>

        <!-- Confirmación de la nueva contraseña -->
        <label for="password2">
            Repite la contraseña
            <span class="asterisco-obligatorio">*</span>
        </label>

        <input type="password"
               id="password2"
               name="password2"
               minlength="8"
               autocomplete="new-password"
               required>

        <!-- Información sobre los requisitos de la contraseña -->
        <p class="texto-secundario" id="requisitos-password">
            La contraseña debe contener al menos 8 caracteres,
            una letra mayúscula, una minúscula y un número.
        </p>

        <!-- Información sobre los campos obligatorios -->
        <p class="asterisco-obligatorio">
            * Campos obligatorios
        </p>

        <!-- Botón de confirmación -->
        <button type="submit">Cambiar contraseña</button>

    </form>

<?php else: ?>

    <!-- Aviso de enlace de recuperación no válido -->
    <p>El enlace no es válido o ha caducado.</p>

    <p>
        <a href="index.php?pagina=recuperar-password">
            Solicitar un nuevo enlace
        </a>
    </p>

<?php endif; ?>

<p>
    <a href="index.php?pagina=login">Volver al inicio de sesión</a>
</p>

<?php require __DIR__ . '/_pie.php'; ?>