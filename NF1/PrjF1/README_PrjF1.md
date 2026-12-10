# PrjF1 — Validació d’usuaris i registre de sessions

Autor: Rasen Medina · 2n DAW

## Objectiu
Continuar RAS Football amb registre, login, logout i propietat dels articles. Mantinc contacte, jugadors i paginació de cinc articles.

## Decisions
Els visitants veuen tots els articles. Els usuaris autenticats només veuen els seus i poden crear, editar i eliminar. El model filtra tant COUNT com SELECT per user_id. Les operacions de modificació també comproven user_id i CSRF. Els articles antics tenen propietari NULL i continuen públics. No els assigno automàticament a cap compte.

La contrasenya es desa amb password_hash i es comprova amb password_verify. El registre valida correu, nickname, nom, fortalesa i confirmació; conserva les dades no sensibles. Les restriccions UNIQUE eviten duplicats fins i tot en peticions simultànies. La sessió desa l'identificador i el nickname, es regenera al login i caduca després de 40 minuts d'inactivitat. La cookie de sessió és HttpOnly i SameSite=Lax; Secure quan hi ha HTTPS. No desa contrasenyes. La durada efectiva depèn també de la configuració del servidor.

## Instal·lació
1. Iniciar Apache i MySQL a XAMPP. Fer còpia de seguretat de la P03.
2. Importar database/pt04_Rasen_Medina.sql a phpMyAdmin.
3. Amb pt04 buida, importar database/migrar_p03.sql una sola vegada. No executar si ja hi ha dades al destí. La P03 no es modifica.
4. Conservar el config.php privat de contacte i PHPMailer existents.
5. Obrir http://localhost/PractiquesPHP/Backend/NF1/PrjF1/.

## Proves pendents a XAMPP
- Visitant: tots els articles, sense controls de modificació; URL directa de creació retorna 403.
- Registre incorrecte, duplicat, contrasenyes diferents; dades no sensibles conservades.
- Login incorrecte i correcte; comprovar hash a phpMyAdmin.
- Crear dos comptes A i B; crear articles amb A, comprovar que B no els veu ni pot editar-los o eliminar-los per URL.
- Provar edició, eliminació POST, token incorrecte, XSS i paginació amb més de cinc articles propis.
- Logout i caducitat després de 40 minuts sense activitat; comprovar cookie al navegador.
- Repetir CRUD de jugadors i enviament de contacte.

## Abast
Recuperació de contrasenya opcional, OAuth, reCAPTCHA i recorda’m no implementats. La cookie de sessió cobreix el requisit de treballar amb cookies. La gestió de jugadors requereix login per protegir les dades personals; qualsevol compte autenticat pot gestionar jugadors. No s’ha introduït un sistema de rols. Abans de publicar a Internet cal limitar intents de login, afegir rols a la gestió, usar HTTPS i credencials MySQL limitades.
