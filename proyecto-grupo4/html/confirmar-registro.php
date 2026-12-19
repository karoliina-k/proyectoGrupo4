<?php

// Incorpora la cabecera común de la aplicación
require __DIR__ . '/_cabecera.php';

?>

<!-- Confirmación del registro satisfactorio -->
<h1>Cuenta creada correctamente</h1>

<!-- Muestra el nombre del usuario registrado -->
<p>
    Bienvenido/a,
    <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>.
</p>

<p>Tu cuenta se ha registrado correctamente.</p>

<!-- Muestra el tipo de cuenta seleccionada -->
<p>
    Tipo de usuario:
    <strong><?= htmlspecialchars($_SESSION['rol']) ?></strong>
</p>

<!-- Redirige al usuario al apartado correspondiente a su rol -->
<a class="boton"
   href="<?= htmlspecialchars($destino) ?>">
    Continuar
</a>

<?php

// Incorpora el pie de página común de la aplicación
require __DIR__ . '/_pie.php';

?>