<?php require __DIR__ . '/_cabecera.php'; ?>

    <h1>Mis anuncios</h1>

    <p><a href="index.php?pagina=publicar-vivienda" class="boton">+ Publicar nueva vivienda</a></p>

    <?php if (empty($viviendas)): ?>
        <p>Todavía no has publicado ninguna vivienda.</p>
    <?php else: ?>
        <div class="lista-viviendas">
            <?php foreach ($viviendas as $v): ?>
                <article class="tarjeta-vivienda">
                    <h2><?= htmlspecialchars($v['titulo']) ?></h2>
                    <p><?= htmlspecialchars($v['ciudad']) ?> &middot; <?= htmlspecialchars(ucfirst($v['tipo'])) ?></p>
                    <p><?= number_format((float) $v['precio_mes'], 2, ',', '.') ?> €/mes</p>
                    <p>
                        Estado:
                        <?= $v['disponible'] ? 'Disponible' : 'No disponible' ?>
                    </p>
                    <p>
                        <a href="index.php?pagina=editar-vivienda&id=<?= (int) $v['id'] ?>">Editar</a>
                        &middot;
                        <a href="index.php?pagina=borrar-vivienda&id=<?= (int) $v['id'] ?>"
                           onclick="return confirm('¿Seguro que quieres borrar este anuncio?');">Borrar</a>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php require __DIR__ . '/_pie.php'; ?>
