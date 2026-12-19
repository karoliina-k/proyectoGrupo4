<?php

// Incorpora la cabecera común de la aplicación
require __DIR__ . '/_cabecera.php';

?>

<!-- Título de la página de acceso -->
<h1>Iniciar sesión</h1>

<!-- Comprueba si la sesión anterior ha caducado -->

<?php if (($_GET['caducada'] ?? '') === '1'): ?>

    <!-- Informa al usuario del motivo del cierre de sesión -->

    <p class="mensaje-error">
        Tu sesión ha caducado. Vuelve a iniciar sesión.
    </p>

<?php endif; ?>









<!-- Comprueba si el controlador ha devuelto algún error -->
<?php if ($error !== null): ?>

    <!-- Muestra el mensaje evitando interpretar código HTML -->
    <p class="mensaje-error">
        <?= htmlspecialchars($error) ?>
    </p>

<?php endif; ?>


<!-- FORMULARIO DE INICIO DE SESIÓN -->

<!--
    method="POST": envía los datos mediante una petición POST.
    action: indica la ruta que procesa el inicio de sesión.
    class: aplica los estilos CSS comunes.
    novalidate: permite utilizar las validaciones del servidor.
-->

<form method="POST"
      action="index.php?pagina=login"
      class="formulario"
      novalidate>


    <!-- CORREO ELECTRÓNICO -->

    <label for="email">
        Correo electrónico
        <span class="asterisco-obligatorio">*</span>
    </label>

    <!--
        type="email": identifica un campo de correo electrónico.
        id: identifica el elemento en el documento.
        name: establece el nombre del dato enviado a PHP.
        placeholder: muestra un ejemplo orientativo.
        autocomplete: permite completar el identificador de usuario.
        required: identifica el campo como obligatorio.
    -->

    <input type="email"
           id="email"
           name="email"
           placeholder="usuario@example.com"
           autocomplete="username"
           required>


    <!-- CONTRASEÑA -->

    <label for="password">
        Contraseña
        <span class="asterisco-obligatorio">*</span>
    </label>

    <!--
        type="password": oculta los caracteres introducidos.
        autocomplete="current-password": identifica una contraseña existente.
    -->

    <input type="password"
           id="password"
           name="password"
           placeholder="Introduce tu contraseña"
           autocomplete="current-password"
           required>


    <!-- Información de los campos obligatorios -->
    <p class="asterisco-obligatorio">
        * Campos obligatorios
    </p>


    <!-- Envía los datos del formulario al controlador -->
    <button type="submit">
        Entrar
    </button>

</form>


<!-- Enlace al formulario de recuperación de contraseña -->
<p>
    <a href="index.php?pagina=recuperar-password">
        ¿Has olvidado tu contraseña?
    </a>
</p>


<!-- Enlace al registro para los usuarios que no tienen cuenta -->
<p>
    ¿No tienes cuenta?
    <a href="index.php?pagina=registro">Regístrate aquí</a>.
</p>


<?php

// Incorpora el pie de página común de la aplicación
require __DIR__ . '/_pie.php';

?>