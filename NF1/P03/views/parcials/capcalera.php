<?php
// Parcial compartit: cada vista defineix el títol i la ruta relativa a P03.
// __DIR__ s'utilitza per incloure fitxers PHP; $rutaBase per als enllaços del navegador.
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapar($titolPagina) ?> | RAS Football</title>
    <link rel="stylesheet" href="<?= escapar($rutaBase) ?>public/css/estils.css">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="<?= escapar($rutaBase) ?>index.php">RAS Football</a>
        <nav aria-label="Navegació principal">
            <a href="<?= escapar($rutaBase) ?>index.php">Notícies</a>
            <a href="<?= escapar($rutaBase) ?>gestio/index.php">Jugadors</a>
            <a href="<?= escapar($rutaBase) ?>contacte/index.php">Contacte</a>
        </nav>
    </header>
