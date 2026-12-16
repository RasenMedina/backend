<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Vista d'administració d'usuaris
 * Descripció: Mostra els comptes i els formularis per gestionar-los.
 */
$titolPagina = 'Gestió d’usuaris';
require BASE_PATH . '/views/parcials/capcalera.php';
?>
<main id="main" class="contenidor ample">
    <h1>Gestió d’usuaris</h1>
    <p>Usuaris registrats: <?= count($usuaris) ?></p>

    <!-- Mostrem el resultat de l'operació anterior després de la redirecció. -->
    <?php if ($missatge !== ''): ?>
        <p class="correcte" role="status"><?= escapar($missatge) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escapar($error) ?></p>
    <?php endif; ?>

    <?php if (empty($usuaris)): ?>
        <p>No hi ha comptes registrats.</p>
    <?php else: ?>
        <div class="taula-scroll">
            <table class="taula-jugadors">
                <thead>
                    <tr>
                        <th scope="col">Usuari</th>
                        <th scope="col">Correu</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Estat</th>
                        <th scope="col">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- El foreach recorre les files recuperades pel model. -->
                    <?php foreach ($usuaris as $usuari): ?>
                        <?php
                        // PDO pot retornar els camps numèrics com a text.
                        // Els convertim a enters abans de comparar-los.
                        $id = (int) $usuari['id'];
                        $admin = (int) $usuari['admin'] === 1;
                        $bloquejat = (int) $usuari['blocked'] === 1;
                        ?>
                        <tr>
                            <!-- Escapem les dades dels usuaris per evitar XSS. -->
                            <td><?= escapar($usuari['nickname']) ?></td>
                            <td><?= escapar($usuari['email']) ?></td>
                            <td><?= $admin ? 'Admin' : 'Usuari' ?></td>
                            <td><?= $bloquejat ? 'Bloquejat' : 'Actiu' ?></td>
                            <td>
                                <?php if ($id === $idActual): ?>
                                    <!-- No mostrem botons per modificar el compte propi. -->
                                    <span>El teu compte</span>
                                <?php else: ?>

                                    <!-- Canvi de rol: només per a comptes actius. -->
                                    <?php if (!$bloquejat): ?>
                                        <form method="post" action="<?= escapar(url('canviar-rol')) ?>">
                                            <!-- Els camps ocults identifiquen la fila i el nou rol. -->
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <input type="hidden" name="valor" value="<?= $admin ? '0' : '1' ?>">
                                            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                                            <button type="submit">
                                                <?= $admin ? 'Treure rol admin' : 'Fer admin' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- No permetem bloquejar ni eliminar administradors. -->
                                    <?php if (!$admin): ?>
                                        <form method="post" action="<?= escapar(url('bloquejar-usuari')) ?>">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <input type="hidden" name="valor" value="<?= $bloquejat ? '0' : '1' ?>">
                                            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                                            <button type="submit">
                                                <?= $bloquejat ? 'Desbloquejar' : 'Bloquejar' ?>
                                            </button>
                                        </form>

                                        <!-- confirm() només demana confirmació. No és AJAX:
                                             l'enviament continua sent un POST normal al servidor. -->
                                        <form method="post" action="<?= escapar(url('eliminar-usuari')) ?>"
                                              onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                                            <button type="submit" class="boto-eliminar">Eliminar</button>
                                        </form>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require BASE_PATH . '/views/parcials/peu.php'; ?>
