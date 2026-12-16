<?php
// Autor: Rasen Medina | PrjF2 — RAS Football.
// Vista compartida: el controlador decideix si és registre o login.
$titolPagina = $accio === 'registre' ? 'Registre' : 'Iniciar sessió'; $rutaBase = '';
require __DIR__.'/parcials/capcalera.php'; ?>
<main class="contenidor"><h1><?= escapar($titolPagina) ?></h1>
<?php foreach ($errors as $error): ?><p class="error"><?= escapar($error) ?></p><?php endforeach; ?>
<form method="post" action="?accio=<?= escapar($accio) ?>">
<input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
<label for="email">Correu</label><input id="email" name="email" type="email" required value="<?= escapar($email) ?>">
<?php if ($accio === 'registre'): ?>
<label for="nickname">Nom d'usuari</label><input id="nickname" name="nickname" required value="<?= escapar($nickname) ?>">
<label for="nom">Nom complet</label><input id="nom" name="nom" required value="<?= escapar($nom) ?>">
<?php endif; ?>
<!-- No posem value a les contrasenyes per evitar exposar-les a l'HTML. -->
<label for="password">Contrasenya</label><input id="password" name="password" type="password" required autocomplete="<?= $accio === 'registre' ? 'new-password' : 'current-password' ?>">
<?php if ($accio === 'registre'): ?><label for="password2">Repeteix la contrasenya</label><input id="password2" name="password2" type="password" required autocomplete="new-password"><?php endif; ?>
<?php if ($accio==='login'): ?>
<!-- El checkbox només demana persistència; la decisió es valida al servidor. -->
<label><input type="checkbox" name="remember" value="1"> Recorda'm durant 30 dies</label>
<?php if (($_SESSION['loginTries']??0)>=3): ?>
<?php if (!empty($captchaConfig['site_key'])): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<div class="g-recaptcha" data-sitekey="<?= escapar($captchaConfig['site_key']) ?>"></div>
<?php else: ?><p class="error">Falta configurar reCAPTCHA.</p><?php endif; ?>
<?php endif; endif; ?>
<button type="submit"><?= escapar($titolPagina) ?></button></form></main>
<?php require __DIR__.'/parcials/peu.php'; ?>
