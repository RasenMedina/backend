<?php
$titolPagina='Gestió d’usuaris'; $rutaBase=''; require __DIR__.'/parcials/capcalera.php'; ?>
<main class="contenidor"><h1>Gestió d’usuaris</h1>
<!-- El token CSRF viatja amb cada petició que elimina dades. -->
<input type="hidden" id="csrf-admin" value="<?= escapar($_SESSION['csrf_token']) ?>">
<p id="estat-usuaris" role="status"></p>
<table class="taula-jugadors"><thead><tr><th>Usuari</th><th>Correu</th><th>Rol</th><th>Acció</th></tr></thead><tbody id="llista-usuaris"></tbody></table>
<script src="public/js/usuaris.js" defer></script></main>
<?php require __DIR__.'/parcials/peu.php'; ?>
