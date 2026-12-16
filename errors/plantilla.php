<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Plantilla d'errors
 * Descripció: Pantalla compartida que no necessita consultar la base de dades.
 */
?>
<!DOCTYPE html>
<html lang="ca"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= escapar($titolError) ?> | RAS Football</title>
<link rel="stylesheet" href="<?= escapar(BASE_URL) ?>public/css/tailwind.css">
</head><body class="bg-slate-100">
<main class="max-w-7xl mx-auto px-4 py-10"><section class="bg-white rounded-lg p-6 border border-slate-400">
<img src="<?= escapar(BASE_URL) ?>public/assets/images/logo.svg" class="w-32" alt="RAS Football">
<h1 class="text-2xl font-bold text-[#123D68]"><?= (int)$codi ?> · <?= escapar($titolError) ?></h1>
<p class="text-slate-700 mb-4"><?= escapar($descripcioError) ?></p>
<a class="underline text-[#123D68]" href="<?= escapar(url()) ?>">Tornar a l'inici</a>
</section></main></body></html>
