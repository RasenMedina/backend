<!DOCTYPE html>
<!-- Autor: Rasen Medina | Vista del formulari de creació. -->
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Afegir article | RAS Football</title>
    <link rel="stylesheet" href="public/css/estils.css">
</head>
<body><main class="contenidor">
    <h1>Afegir article</h1>
    <p>Introdueix el títol i el cos de la notícia.</p>
    <?php if (isset($errors['general'])): ?>
        <p class="error"><?= escapar($errors['general']) ?></p>
    <?php endif; ?>
    <form action="index.php?accio=crear" method="POST">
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
</main></body></html>
