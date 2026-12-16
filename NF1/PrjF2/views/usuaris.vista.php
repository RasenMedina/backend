<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Vista d'administració
 * Descripció: Llistat d'usuaris amb accions AJAX i comprovació CSRF.
 */
$titolPagina='Gestió d’usuaris';
require BASE_PATH.'/views/parcials/capcalera.php';
?>
<main id="main" class="contenidor ample">
<h1>Gestió d’usuaris</h1>
<input type="hidden" id="csrf-admin" value="<?= escapar($_SESSION['csrf_token']) ?>">
<p id="estat-usuaris" role="status"></p>
<div class="taula-scroll"><table class="taula-jugadors">
<thead><tr><th>Usuari</th><th>Correu</th><th>Rol</th><th>Estat</th><th>Accions</th></tr></thead>
<tbody id="llista-usuaris" data-endpoint="<?= escapar(BASE_URL.'index.php?ajax=1') ?>"></tbody>
</table></div>
<script src="<?= escapar(BASE_URL) ?>public/js/usuaris.js" defer></script>
</main>
<?php require BASE_PATH.'/views/parcials/peu.php'; ?>
