<?php require __DIR__ . '/_cabecera.php'; ?>

<h1>Buscar alojamiento</h1>

<!-- Formulario de búsqueda y filtrado de alojamientos -->

<form action="index.php" method="get">

    <!-- Identifica la página que debe cargar el controlador -->
    <input type="hidden" name="pagina" value="buscar-vivienda">

    <div>

        <!-- Permite seleccionar el tipo de alojamiento -->
        <label for="tipo">Tipo de alojamiento</label>

        <select name="tipo" id="tipo">

            <option value="">Todos</option>

            <option value="piso"
                <?= $filtros['tipo'] === 'piso' ? 'selected' : '' ?>>
                Piso
            </option>

            <option value="habitacion"
                <?= $filtros['tipo'] === 'habitacion' ? 'selected' : '' ?>>
                Habitación
            </option>

        </select>

    </div>

    <div>

        <!-- Permite filtrar los alojamientos por ciudad -->
        <label for="ciudad">Ciudad</label>

        <input type="text"
               name="ciudad"
               id="ciudad"
               placeholder="Ejemplo: Manresa"
               value="<?= htmlspecialchars($filtros['ciudad']) ?>">

    </div>

    <div>

        <!-- Permite establecer el precio mínimo mensual -->
        <label for="precio_min">Precio mínimo (€)</label>

        <input type="number"
               name="precio_min"
               id="precio_min"
               min="0"
               step="0.01"
               placeholder="Ejemplo: 300"
               value="<?= htmlspecialchars($filtros['precio_min']) ?>">

    </div>

    <div>

        <!-- Permite establecer el precio máximo mensual -->
        <label for="precio_max">Precio máximo (€)</label>

        <input type="number"
               name="precio_max"
               id="precio_max"
               min="0"
               step="0.01"
               placeholder="Ejemplo: 700"
               value="<?= htmlspecialchars($filtros['precio_max']) ?>">

    </div>

    <!-- Envía los filtros al controlador -->
    <button type="submit">Buscar alojamiento</button>

</form>

<!-- Mostramos un mensaje si los filtros no son válidos -->

<?php if ($error !== null): ?>

    <p class="mensaje-error">
        <?= htmlspecialchars($error) ?>
    </p>

<?php else: ?>

    <h2>Alojamientos disponibles</h2>

    <!-- Comprobamos si existen alojamientos disponibles -->

    <?php if (empty($viviendas)): ?>

        <p>No se han encontrado alojamientos.</p>

    <?php else: ?>

        <div class="lista-viviendas">

            <?php foreach ($viviendas as $v): ?>

                <article class="tarjeta-vivienda">

                    <?php
                    // Recuperamos las fotografías asociadas a la vivienda
                    $fotos = Vivienda::listarFotos((int) $v['id']);
                    ?>

                    <?php if (!empty($fotos)): ?>

                        <!-- Mostramos la primera fotografía de la vivienda -->

                        <img src="imagenes/uploads/<?= rawurlencode($fotos[0]['nombre_archivo']) ?>"
                             alt="Fotografía del alojamiento"
                             width="200">

                    <?php endif; ?>

                    <h2><?= htmlspecialchars($v['titulo']) ?></h2>

                    <p><?= htmlspecialchars($v['ciudad']) ?></p>

                    <p><?= htmlspecialchars($v['tipo']) ?></p>

                    <p><?= htmlspecialchars($v['descripcion']) ?></p>

                    <p>
                        <?= number_format(
                            (float) $v['precio_mes'], 2, ',', '.'
                        ) ?> €/mes
                    </p>

                    <!-- Acceso al detalle del alojamiento seleccionado -->

                    <p>
                        <a href="index.php?pagina=detalle-vivienda&id=<?= (int) $v['id'] ?>"
                           class="boton">
                            Ver detalle
                        </a>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/_pie.php'; ?>