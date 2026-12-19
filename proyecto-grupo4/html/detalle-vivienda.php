<?php require __DIR__ . '/_cabecera.php'; ?>

<h1>Detalle del alojamiento</h1>

<article class="tarjeta-vivienda">

    <h2><?= htmlspecialchars($vivienda['titulo']) ?></h2>

    <!-- Mostramos las fotografías asociadas a la vivienda -->

    <?php foreach ($fotos as $foto): ?>

        <img src="imagenes/uploads/<?= rawurlencode($foto['nombre_archivo']) ?>"
             alt="Fotografía del alojamiento"
             width="300">

    <?php endforeach; ?>

    <p>
        <strong>Tipo:</strong>
        <?= htmlspecialchars($vivienda['tipo']) ?>
    </p>

    <p>
        <strong>Ciudad:</strong>
        <?= htmlspecialchars($vivienda['ciudad']) ?>
    </p>

    <p>
        <strong>Precio:</strong>

        <?= number_format(
            (float) $vivienda['precio_mes'], 2, ',', '.'
        ) ?> €/mes
    </p>

    <p>
        <strong>Superficie:</strong>
        <?= htmlspecialchars((string) ($vivienda['metros'] ?? 'No indicada')) ?>
        <?php if ($vivienda['metros'] !== null): ?> m² <?php endif; ?>
    </p>

    <p>
        <strong>Número de habitaciones:</strong>
        <?= htmlspecialchars((string) ($vivienda['num_habitaciones'] ?? 'No indicado')) ?>
    </p>

    <h3>Descripción</h3>

    <p><?= htmlspecialchars($vivienda['descripcion']) ?></p>

</article>

<p>
    <a href="index.php?pagina=buscar-vivienda" class="boton">
        Volver a buscar alojamiento
    </a>
</p>

<?php require __DIR__ . '/_pie.php'; ?>