<?php
// Autor: Rasen Medina | Controlador: validació, navegació i lògica.
$accio = $_GET['accio'] ?? 'llistar';
if (!in_array($accio, ['llistar', 'crear'], true)) {
    http_response_code(404);
    exit('Acció no vàlida.');
}
$titol = '';
$cos = '';
$errors = [];
try {
    $pdo = connectarBD();
    if ($accio === 'crear') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validem el token per evitar peticions CSRF.
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                exit('Petició no vàlida.');
            }
            // Acceptem només cadenes i eliminem espais dels extrems.
            $titol = is_string($_POST['titol'] ?? null) ? trim($_POST['titol']) : '';
            $cos = is_string($_POST['cos'] ?? null) ? trim($_POST['cos']) : '';
            if ($titol === '' || mb_strlen($titol, 'UTF-8') > 150) {
                $errors['titol'] = 'Introdueix un títol de fins a 150 caràcters.';
            }
            if ($cos === '' || mb_strlen($cos, 'UTF-8') > 10000) {
                $errors['cos'] = 'Introdueix un cos de fins a 10.000 caràcters.';
            }
            if (empty($errors)) {
                if (inserirArticle($pdo, $titol, $cos)) {
                    // POST/Redirect/GET evita repetir la inserció en refrescar.
                    $_SESSION['missatge'] = 'Article afegit correctament!';
                    header('Location: index.php?pagina=1', true, 303);
                    exit;
                }
                $errors['general'] = 'No s’ha pogut desar l’article.';
            }
        }
        require __DIR__ . '/../../views/crear.vista.php';
        return;
    }
    // Si no hi ha articles, oferim el formulari de creació.
    $totalArticles = comptarArticles($pdo);
    if ($totalArticles === 0) {
        header('Location: index.php?accio=crear');
        exit;
    }
    $perPagina = 5;
    // ceil arrodoneix cap amunt: 12 / 5 = 2,4 -> 3 pàgines.
    $totalPagines = (int) ceil($totalArticles / $perPagina);
    // Validem el GET: si falta o és invàlid, utilitzem la pàgina 1.
    $pagina = filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $pagina = $pagina === false ? 1 : min($pagina, $totalPagines);
    // Pàgina 1: offset 0; pàgina 2: offset 5; pàgina 3: offset 10.
    $offset = ($pagina - 1) * $perPagina;
    $articles = obtenirArticles($pdo, $perPagina, $offset);
    $missatge = $_SESSION['missatge'] ?? '';
    unset($_SESSION['missatge']); // Missatge visible una sola vegada.
    require __DIR__ . '/../../views/articles.vista.php';
} catch (PDOException $e) {
    // El detall tècnic queda al registre, no es mostra al navegador.
    error_log('P03 PDO: ' . $e->getMessage());
    http_response_code(500);
    die('No s’ha pogut accedir a la base de dades. Comprova MySQL i l’esquema SQL.');
}
