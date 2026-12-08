<?php
require __DIR__ . '/_cabecera.php';

if (!$vivienda) {
    echo '<p class="mensaje-error">Esta vivienda no existe o no te pertenece.</p>';
    require __DIR__ . '/_pie.php';
    exit;
}

$fotos = Vivienda::listarFotos($vivienda['id']);
?>

    <h1>Editar vivienda</h1>

    <?php if ($error !== null): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($fotos)): ?>
        <div class="galeria-fotos">
            <?php foreach ($fotos as $foto): ?>
                <img src="imagenes/uploads/<?= htmlspecialchars($foto['nombre_archivo']) ?>" alt="Foto de la vivienda" width="120">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=editar-vivienda&id=<?= (int) $vivienda['id'] ?>"
          class="formulario" enctype="multipart/form-data" novalidate>

        <label for="titulo">Título del anuncio</label>
        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($vivienda['titulo']) ?>" required>

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <option value="piso" <?= $vivienda['tipo'] === 'piso' ? 'selected' : '' ?>>Piso completo</option>
            <option value="habitacion" <?= $vivienda['tipo'] === 'habitacion' ? 'selected' : '' ?>>Habitación</option>
        </select>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="4" required><?= htmlspecialchars($vivienda['descripcion']) ?></textarea>

        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad" value="<?= htmlspecialchars($vivienda['ciudad']) ?>" required>

        <label for="direccion">Dirección (opcional)</label>
        <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($vivienda['direccion'] ?? '') ?>">

        <label for="precio_mes">Precio al mes (€)</label>
        <input type="number" id="precio_mes" name="precio_mes" min="1" step="0.01" value="<?= htmlspecialchars((string) $vivienda['precio_mes']) ?>" required>

        <label for="metros">Metros cuadrados (opcional)</label>
        <input type="number" id="metros" name="metros" min="1" value="<?= htmlspecialchars((string) ($vivienda['metros'] ?? '')) ?>">

        <label for="num_habitaciones">Número de habitaciones (solo si es un piso)</label>
        <input type="number" id="num_habitaciones" name="num_habitaciones" min="1" value="<?= htmlspecialchars((string) ($vivienda['num_habitaciones'] ?? '')) ?>">

        <label>
            <input type="checkbox" name="disponible" <?= $vivienda['disponible'] ? 'checked' : '' ?>>
            Vivienda disponible
        </label>

        <label for="fotos">Añadir más fotos (opcional)</label>
        <input type="file" id="fotos" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple>

        <button type="submit">Guardar cambios</button>
    </form>

<?php require __DIR__ . '/_pie.php'; ?>
