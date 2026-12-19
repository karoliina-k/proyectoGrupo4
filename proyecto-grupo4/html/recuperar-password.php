<?php require __DIR__ . '/_cabecera.php'; ?>

<h1>Recuperar contraseña</h1>

<p>Introduce tu correo electrónico para recibir un enlace de recuperación.</p>

<!-- Se muestran los mensajes de error -->
<?php if ($error !== null): ?>
    <p class="mensaje-error">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<!-- Se muestra el mensaje de recuperación -->
<?php if ($mensaje !== null): ?>
    <p><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<!-- Formulario de solicitud de recuperación -->
<form method="POST"
      action="index.php?pagina=recuperar-password"
      class="formulario">

    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email"
           placeholder="usuario@example.com" required>

    <button type="submit">Enviar enlace</button>

</form>

<p>
    <a href="index.php?pagina=login">Volver al inicio de sesión</a>
</p>

<?php require __DIR__ . '/_pie.php'; ?>