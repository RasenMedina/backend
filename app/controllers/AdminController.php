<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador d'administració
 * Descripció: Gestiona els usuaris amb formularis GET i POST, sense AJAX.
 */

// La capçalera amaga el menú Admin als altres usuaris, però això no és una
// protecció suficient: qualsevol persona pot escriure una URL manualment.
// esAdmin() consulta a la BD el rol i l'estat del compte autenticat.
if (!esAdmin()) {
    errorHttp(403);
}

// Evitem que el navegador desi una resposta amb informació dels comptes.
header('Cache-Control: no-store');

// 1. CONSULTA DEL LLISTAT (GET).
if ($accio === 'usuaris') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        errorHttp(405);
    }

    // El model obté només ID, nickname, email, rol i estat.
    // No recupera les contrasenyes ni els tokens dels comptes.
    $usuaris = llistarUsuaris($pdo);
    $idActual = usuariId();

    // Missatges flash: es guarden fins al GET posterior a un formulari.
    $missatge = $_SESSION['admin_missatge'] ?? '';
    $error = $_SESSION['admin_error'] ?? '';
    unset($_SESSION['admin_missatge'], $_SESSION['admin_error']);

    // La vista rep les dades i les mostra amb HTML. No executa SQL.
    require BASE_PATH . '/views/usuaris.vista.php';
    return;
}

// 2. OPERACIONS QUE MODIFIQUEN LA BASE DE DADES (POST).
// La llista d'accions és tancada: no executem cap operació desconeguda.
if (!in_array($accio, ['eliminar-usuari', 'canviar-rol', 'bloquejar-usuari'], true)) {
    errorHttp(404);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorHttp(405);
}

// Comprovem el token de sessió abans de modificar qualsevol dada.
comprovarCSRF();

$idActual = usuariId();
$id = filter_var(
    $_POST['id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$missatge = '';
$error = '';

// No es poden executar aquestes operacions sobre el compte propi.
if ($id === false || $id === $idActual) {
    $error = 'Identificador incorrecte o operació sobre el compte propi.';
} elseif ($accio === 'eliminar-usuari') {
    // El model només elimina comptes no administradors.
    // Els articles es conserven amb user_id NULL; els tokens s'eliminen.
    if (eliminarUsuari($pdo, $id)) {
        $missatge = 'Usuari eliminat correctament.';
    } else {
        $error = 'L’usuari no existeix o no es pot eliminar.';
    }
} else {
    // 0 significa desactivar el rol/bloqueig; 1 significa activar-lo.
    // El valor rebut del formulari no és fiable fins que el validem.
    $valor = campPost('valor');
    if (!in_array($valor, ['0', '1'], true)) {
        $error = 'El valor rebut no és vàlid.';
    } else {
        // El nom de columna el decideix el controlador, mai el navegador.
        $camp = $accio === 'canviar-rol' ? 'admin' : 'blocked';

        // El model comprova els permisos i revoca els tokens en el canvi.
        if (canviarEstatUsuari($pdo, $id, $camp, (int) $valor, $idActual)) {
            $missatge = $accio === 'canviar-rol'
                ? 'Rol actualitzat correctament.'
                : 'Estat del compte actualitzat correctament.';
        } else {
            $error = 'No es pot modificar aquest compte.';
        }
    }
}

// 3. POST/REDIRECT/GET.
// Guardem el resultat a la sessió i tornem al llistat mitjançant un GET.
// Això evita repetir una eliminació en recarregar la pàgina amb F5.
$_SESSION['admin_missatge'] = $missatge;
$_SESSION['admin_error'] = $error;
redirigir('usuaris');
