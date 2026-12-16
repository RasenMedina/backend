<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Vista d’articles
 * Descripció: Llista notícies, cerca, preferències i paginació.
 */
// Capçalera i navegació compartides.
$titolPagina = 'Notícies';
require BASE_PATH . '/views/parcials/capcalera.php';
?>
<main id="main" class="contenidor ample">
    <h1><?= $uid===null?'Fòrum de RAS Football':'Els meus articles i debats' ?></h1>
    <form method="get" action="<?= escapar(BASE_URL) ?>index.php">
        <input type="hidden" name="accio" value="llistar">
        <label for="search">Cerca per títol o contingut</label>
        <input id="search" type="search" name="search" value="<?= escapar($cerca) ?>" maxlength="150">
        <button type="submit">Cercar</button>
    </form>
    <?php if ($historial): ?><p>Últimes cerques: <?php foreach ($historial as $terme): ?>
        <a href="<?= escapar(url('llistar',['search'=>$terme])) ?>"><?= escapar($terme) ?></a> ·
    <?php endforeach; ?></p><?php endif; ?>
    <!-- Els selectors envien POST; la cerca GET es conserva a l'acció. -->
    <form method="post" action="<?= escapar(url('llistar',['search'=>$cerca])) ?>">
      <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
      <label for="ordre">Ordenació</label><select id="ordre" name="orderBy" onchange="this.form.submit()">
      <?php foreach (['date-desc'=>'Més recents','date-asc'=>'Més antics','az'=>'A–Z','za'=>'Z–A'] as $k=>$label): ?>
      <option value="<?= $k ?>" <?= $ordre===$k?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select>
      <label for="quantitat">Articles per pàgina</label><select id="quantitat" name="postsPerPage" onchange="this.form.submit()">
      <?php foreach ([5,10,20] as $n): ?><option <?= $perPagina===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></select><button>Aplicar</button>
    </form>
    <?php if ($cerca!==''): ?><p>Resultats per a: <?= escapar($cerca) ?></p><?php endif; ?>
    <p><?= $totalArticles ?> articles · Pàgina <?= $pagina ?> de <?= $totalPagines ?></p>
    <?php if ($uid !== null): ?><a class="boto" href="<?= escapar(url('crear')) ?>">Afegir article</a><?php endif; ?>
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
                <a class="boto" href="<?= escapar(url('editar',['id'=>(int)$article['id']])) ?>">Editar</a>
                <form method="post" action="<?= escapar(url('eliminar',['id'=>(int)$article['id']])) ?>" onsubmit="return confirm('Vols eliminar aquest article?')">
                    <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><button type="submit">Eliminar</button>
                </form>
                <?php endif; ?></article>
        <?php endforeach; ?>
    </div>
    <!-- Segon div: navegació. Els extrems no tenen enllaços actius. -->
    <div class="paginacio" role="navigation" aria-label="Paginació">
        <?php if ($pagina > 1): ?>
            <a class="boto" href="<?= escapar(url('llistar',['pagina'=>$pagina-1,'search'=>$cerca])) ?>">Anterior</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Anterior</span>
        <?php endif; ?>
        <span><?= $pagina ?> / <?= $totalPagines ?></span>
        <?php if ($pagina < $totalPagines): ?>
            <a class="boto" href="<?= escapar(url('llistar',['pagina'=>$pagina+1,'search'=>$cerca])) ?>">Següent</a>
        <?php else: ?>
            <span class="desactivat" aria-disabled="true">Següent</span>
        <?php endif; ?>
    </div>
</main><?php require BASE_PATH . '/views/parcials/peu.php'; ?>
