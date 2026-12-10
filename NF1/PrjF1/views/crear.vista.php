<?php
// Autor: Rasen Medina | PrjF1.
// Reutilitzem la capçalera i la navegació de tota la P03.
$titolPagina = $accio === 'editar' ? 'Editar article' : 'Afegir article';
$rutaBase = '';
require __DIR__ . '/parcials/capcalera.php';
?>
<main class="contenidor">
    <h1><?= escapar($titolPagina) ?></h1>
    <p>Introdueix el títol i el cos de la notícia.</p>
    <?php if (isset($errors['general'])): ?>
        <p class="error"><?= escapar($errors['general']) ?></p>
    <?php endif; ?>
    <form action="index.php?accio=<?= escapar($accio) ?>&amp;id=<?= (int)$id ?>" method="POST">
        <!-- Token de sessió per validar la petició al controlador. -->
        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
        <label for="titol">Títol</label>
        <!-- Conservem les dades si la validació falla. -->
        <input id="titol" name="titol" maxlength="150" required value="<?= escapar($titol) ?>">
        <?php if (isset($errors['titol'])): ?><p class="error"><?= escapar($errors['titol']) ?></p><?php endif; ?>
        <label for="cos">Cos de l’article</label>
        <textarea id="cos" name="cos" rows="8" maxlength="10000" required><?= escapar($cos) ?></textarea>
        <?php if (isset($errors['cos'])): ?><p class="error"><?= escapar($errors['cos']) ?></p><?php endif; ?>
        <button type="submit">Desar article</button>
    </form>
    <p><a href="index.php">Tornar al llistat</a></p>
</main><?php require __DIR__ . '/parcials/peu.php'; ?>
