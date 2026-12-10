<?php
// Autor: Rasen Medina | PrjF1.
// Reutilitzem la capçalera i la navegació de tota la P03.
$titolPagina = 'Notícies';
$rutaBase = '';
require __DIR__ . '/parcials/capcalera.php';
?>
<main class="contenidor">
    <h1>Notícies de RAS Football</h1>
    <p><?= $totalArticles ?> articles · Pàgina <?= $pagina ?> de <?= $totalPagines ?></p>
    <?php if ($uid !== null): ?><a class="boto" href="index.php?accio=crear">Afegir article</a><?php endif; ?>
    <?php if (!$articles): ?><p>No hi ha articles per mostrar.</p><?php endif; ?>
    <?php if ($missatge !== ''): ?>
        <p class="correcte"><?= escapar($missatge) ?></p>
    <?php endif; ?>
    <!-- Primer div: articles recuperats pel model. No hi ha SQL a la vista. -->
    <div class="articles">
        <?php foreach ($articles as $article): ?>
            <article>
                <h2><?= escapar($article['titol']) ?></h2>
                <!-- Escapem abans de convertir els salts de línia en HTML. -->
                <p><?= nl2br(escapar($article['cos'])) ?></p>
            <?php if ($uid !== null): ?>
                <!-- El controlador torna a verificar la propietat i el token. -->
                <a class="boto" href="?accio=editar&amp;id=<?= (int)$article['id'] ?>">Editar</a>
                <form method="post" action="?accio=eliminar&amp;id=<?= (int)$article['id'] ?>" onsubmit="return confirm('Vols eliminar aquest article?')">
                    <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><button type="submit">Eliminar</button>
                </form>
                <?php endif; ?></article>
        <?php endforeach; ?>
    </div>
    <!-- Segon div: navegació. Els extrems no tenen enllaços actius. -->
    <div class="paginacio" role="navigation" aria-label="Paginació">
        <?php if ($pagina > 1): ?>
            <a class="boto" href="?pagina=<?= $pagina - 1 ?>">Anterior</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Anterior</span>
        <?php endif; ?>
        <span><?= $pagina ?> / <?= $totalPagines ?></span>
        <?php if ($pagina < $totalPagines): ?>
            <a class="boto" href="?pagina=<?= $pagina + 1 ?>">Següent</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Següent</span>
        <?php endif; ?>
    </div>
</main><?php require __DIR__ . '/parcials/peu.php'; ?>
