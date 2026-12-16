<?php
// Autor: Rasen Medina | PrjF2.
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
            <?php if (($accio??'')==='llistar' && $rutaBase===''): ?>
            <!-- GET permet compartir la cerca i conservar-la a la paginació. -->
            <form method="get" action="index.php"><input type="search" name="search" aria-label="Cercar notícies" placeholder="Cercar notícies" value="<?= escapar($cerca??'') ?>"><button>Cercar</button></form>
            <?php endif; ?>
            <?php if (esAdmin()): ?><a href="<?= escapar($rutaBase) ?>index.php?accio=usuaris">Gestionar usuaris</a><?php endif; ?>
            <a href="<?= escapar($rutaBase) ?>index.php">Notícies</a>
            <?php if (usuariId() !== null): ?>
            <a href="<?= escapar($rutaBase) ?>gestio/index.php">Jugadors</a>
            <?php endif; ?>
            <a href="<?= escapar($rutaBase) ?>contacte/index.php">Contacte</a>
        <?php if (usuariId() === null): ?>
            <a href="<?= escapar($rutaBase) ?>index.php?accio=login">Iniciar sessió</a>
            <a href="<?= escapar($rutaBase) ?>index.php?accio=registre">Registre</a>
            <?php else: ?>
            <span><?= escapar($_SESSION['nickname']) ?></span>
            <form method="post" action="<?= escapar($rutaBase) ?>index.php?accio=logout" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><button type="submit">Sortir</button>
            </form>
            <?php endif; ?>
        </nav>
    </header>
