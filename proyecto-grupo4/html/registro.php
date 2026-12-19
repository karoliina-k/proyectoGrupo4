<?php require __DIR__ . '/_cabecera.php'; ?>

<h1>Crear cuenta</h1>

<!-- Se muestran los errores devueltos por el servidor -->
<?php if ($error !== null): ?>
    <p class="mensaje-error">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<!-- Formulario de registro de usuarios -->
<form method="POST"
      action="index.php?pagina=registro"
      class="formulario"
      id="form-registro"
      novalidate>

    <!-- Nombre del usuario -->
    <label for="nombre">
        Nombre <span class="asterisco-obligatorio">*</span>
    </label>

    <input type="text" id="nombre" name="nombre"
           placeholder="Ejemplo: Juan"
           autocomplete="name" required>

    <!-- Correo electrónico -->
    <label for="email">
        Correo electrónico <span class="asterisco-obligatorio">*</span>
    </label>

    <input type="email" id="email" name="email"
           placeholder="usuario@example.com"
           autocomplete="email" required>

    <!-- Teléfono opcional -->
    <label for="telefono">Teléfono (opcional)</label>

    <input type="tel" id="telefono" name="telefono"
           autocomplete="tel">

    <!-- Contraseña del usuario -->
    <label for="password">
        Contraseña <span class="asterisco-obligatorio">*</span>
    </label>

    <input type="password" id="password" name="password"
           minlength="8" autocomplete="new-password"
           aria-describedby="requisitos-password" required>

    <!-- Confirmación de la contraseña -->
    <label for="password2">
        Repite la contraseña <span class="asterisco-obligatorio">*</span>
    </label>

    <input type="password" id="password2" name="password2"
           minlength="8" autocomplete="new-password" required>

    <!-- Información sobre los requisitos de la contraseña -->
    <p class="texto-secundario" id="requisitos-password">
        La contraseña debe contener al menos 8 caracteres,
        una letra mayúscula, una minúscula y un número.
    </p>

    <!-- Información sobre los campos obligatorios -->
    <p class="asterisco-obligatorio">
        * Campos obligatorios
    </p>

    <!-- Selección del tipo de usuario -->
    <fieldset>

        <legend>
            Tipo de cuenta
            <span class="asterisco-obligatorio">*</span>
        </legend>

        <div class="opciones-usuario">

            <label>
                <input type="radio" name="rol"
                       value="inquilino" required>
                Inquilino (busco vivienda)
            </label>

            <label>
                <input type="radio" name="rol"
                       value="propietario">
                Propietario (publico viviendas)
            </label>

        </div>

    </fieldset>

    <!-- Botón de envío del formulario -->
    <button type="submit">Crear cuenta</button>

</form>

<p>
    ¿Ya tienes cuenta?
    <a href="index.php?pagina=login">Inicia sesión</a>.
</p>

<?php require __DIR__ . '/_pie.php'; ?>