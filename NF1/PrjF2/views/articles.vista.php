<?php
// Autor: Rasen Medina | PrjF2.
// Reutilitzem la capçalera i la navegació de tota la P03.
$titolPagina = 'Notícies';
$rutaBase = '';
require __DIR__ . '/parcials/capcalera.php';
?>
<main class="contenidor">
    <h1>Notícies de RAS Football</h1>
    <!-- Els selectors envien POST; la cerca GET es conserva a l'acció. -->
    <form method="post" action="?<?= escapar(http_build_query(['search'=>$cerca])) ?>">
      <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
      <label for="ordre">Ordenació</label><select id="ordre" name="orderBy" onchange="this.form.submit()">
      <?php foreach (['date-desc'=>'Més recents','date-asc'=>'Més antics','az'=>'A–Z','za'=>'Z–A'] as $k=>$label): ?>
      <option value="<?= $k ?>" <?= $ordre===$k?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select>
      <label for="quantitat">Articles per pàgina</label><select id="quantitat" name="postsPerPage" onchange="this.form.submit()">
      <?php foreach ([5,10,20] as $n): ?><option <?= $perPagina===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></select><button>Aplicar</button>
    </form>
    <?php if ($cerca!==''): ?><p>Resultats per a: <?= escapar($cerca) ?></p><?php endif; ?>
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
            <a class="boto" href="?<?= escapar(http_build_query(['pagina'=>$pagina-1,'search'=>$cerca])) ?>">Anterior</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Anterior</span>
        <?php endif; ?>
        <span><?= $pagina ?> / <?= $totalPagines ?></span>
        <?php if ($pagina < $totalPagines): ?>
            <a class="boto" href="?<?= escapar(http_build_query(['pagina'=>$pagina+1,'search'=>$cerca])) ?>">Següent</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Següent</span>
        <?php endif; ?>
    </div>
</main><?php require __DIR__ . '/parcials/peu.php'; ?>
