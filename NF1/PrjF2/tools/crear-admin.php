<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Alta de l'administrador de demostració
 * Descripció: Crea un compte acadèmic explícitament des del terminal, mai des del web.
 */
if (PHP_SAPI!=='cli') { http_response_code(403); exit; }
require dirname(__DIR__).'/app/bootstrap.php';
if (($argv[1]??'')!=='--demo') {
    echo "Ús: php tools/crear-admin.php --demo\nNomés per a una instal·lació local acadèmica.\n";
    exit(1);
}
try {
    $pdo=connectarBD();
    $email='admin@rasfootball.test';
    $password='RasDemoAdmin2026!';
    $u=buscarUsuari($pdo,$email);
    if ($u) {
        if ((int)obtenirUsuari($pdo,(int)$u['id'])['admin']===1 && (int)$u['blocked']===0 && $u['social_provider']==='' && password_verify($password,$u['password'])) {
            echo "El compte demo ja existeix i és correcte.\n";
        } else {
            // No sobreescrivim ni promovem comptes existents accidentalment.
            echo "El correu demo ja existeix amb altres dades. No s'ha modificat res.\n";
            exit(1);
        }
    } else {
        $q=$pdo->prepare('INSERT INTO users(nickname,fullname,email,password,admin) VALUES (?,?,?,?,1)');
        $q->execute(['admin_ras','Administrador de demostració',$email,password_hash($password,PASSWORD_DEFAULT)]);
        echo "Administrador demo creat correctament.\n";
    }
    echo "Correu: $email\nContrasenya de demostració: $password\n";
} catch (Throwable $e) {
    fwrite(STDERR,"No s'ha pogut crear l'administrador. Revisa la BD i l'esquema.\n");
    exit(1);
}
