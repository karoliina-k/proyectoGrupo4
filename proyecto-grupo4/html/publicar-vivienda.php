<?php require __DIR__ . '/_cabecera.php'; ?>

    <h1>Publicar vivienda</h1>

    <?php if ($error !== null): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=publicar-vivienda" class="formulario"
          enctype="multipart/form-data" novalidate>

        <label for="titulo">Título del anuncio</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <option value="piso">Piso completo</option>
            <option value="habitacion">Habitación</option>
        </select>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad" required>

        <label for="direccion">Dirección (opcional)</label>
        <input type="text" id="direccion" name="direccion">

        <label for="precio_mes">Precio al mes (€)</label>
        <input type="number" id="precio_mes" name="precio_mes" min="1" step="0.01" required>

        <label for="metros">Metros cuadrados (opcional)</label>
        <input type="number" id="metros" name="metros" min="1">

        <label for="num_habitaciones">Número de habitaciones (solo si es un piso)</label>
        <input type="number" id="num_habitaciones" name="num_habitaciones" min="1">

        <label for="fotos">Fotos (puedes seleccionar varias)</label>
        <input type="file" id="fotos" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple>

        <button type="submit">Publicar</button>
    </form>

<?php require __DIR__ . '/_pie.php'; ?>
