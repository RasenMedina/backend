<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Vista del perfil
 * Descripció: Mostra les dades actuals i els formularis de modificació.
 */
$titolPagina=$accio==='contrasenya'?'Canviar contrasenya':'El meu perfil';
require BASE_PATH.'/views/parcials/capcalera.php';
?>
<main id="main" class="contenidor">
<h1><?= escapar($titolPagina) ?></h1>
<?php if ($missatge!==''): ?><p class="correcte" role="status"><?= escapar($missatge) ?></p><?php endif; ?>
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>
<?php if ($accio==='perfil'): ?>
    <?php if ($usuari['image_mime']): ?>
        <img class="avatar" src="<?= escapar(url('avatar')) ?>" alt="Imatge del teu perfil">
    <?php endif; ?>
    <!-- multipart/form-data és necessari per enviar fitxers a $_FILES. -->
    <form method="post" action="<?= escapar(url('perfil')) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
        <label for="nickname">Nom d'usuari</label>
        <input id="nickname" name="nickname" required maxlength="20" value="<?= escapar($nickname) ?>">
        <label for="nom">Nom complet</label>
        <input id="nom" name="nom" required maxlength="100" value="<?= escapar($nom) ?>">
        <label for="email">Correu electrònic (només lectura)</label>
        <input id="email" type="email" readonly value="<?= escapar($usuari['email']) ?>">
        <label for="avatar">Nova imatge de perfil (opcional)</label>
        <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp">
        <?php if ($usuari['image_mime']): ?><label><input type="checkbox" name="treure" value="1"> Eliminar la imatge actual</label><?php endif; ?>
        <button type="submit">Desar perfil</button>
    </form>
    <?php if ($usuari['social_provider']===''): ?><p><a class="boto" href="<?= escapar(url('contrasenya')) ?>">Canviar contrasenya</a></p><?php endif; ?>
<?php else: ?>
    <form method="post" action="<?= escapar(url('contrasenya')) ?>">
        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
        <label for="actual">Contrasenya actual</label>
        <input id="actual" name="actual" type="password" autocomplete="current-password" required>
        <label for="nova">Nova contrasenya</label>
        <input id="nova" name="nova" type="password" autocomplete="new-password" required>
        <label for="repetir">Repeteix la nova contrasenya</label>
        <input id="repetir" name="repetir" type="password" autocomplete="new-password" required>
        <button type="submit">Canviar contrasenya</button>
    </form>
    <p><a href="<?= escapar(url('perfil')) ?>">Tornar al perfil</a></p>
<?php endif; ?>
</main>
<?php require BASE_PATH.'/views/parcials/peu.php'; ?>
