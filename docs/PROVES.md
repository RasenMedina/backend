# Pla de comprovacions — RAS Football

**Autor:** Rasen Mediñà i Masdeu

Les proves del terminal s'han de fer amb el PHP de XAMPP, perquè la versió i les extensions han de ser les que executa Apache.

## 1. Comprovacions ràpides

Des de Git Bash, dins de la carpeta de la versió que provaràs:

```bash
/c/xampp/php/php.exe tests/proves.php --bdd
/c/xampp/php/php.exe tools/crear-admin.php --demo
```

La primera comanda revisa sintaxi de PHP i funcions, i prova SQL dins d'una transacció amb rollback. Els autocontadors poden avançar, encara que les files de prova no es conservin. La segona inicialitza explícitament el compte d'administrador acadèmic; no sobreescriu comptes existents. Torna a executar la primera després per comprovar el rol.

## 2. Proves de navegador

| Prova | Resultat esperat |
|---|---|
| Obrir la Home i crear un compte nou | Mateixa estructura Tailwind, fitxes amb fotos i dos formularis. |
| Cerca «Argentina» o «Guardiola» a la capçalera | Només fitxes coincidents; en obrir-se l'historial mostra la cerca. |
| Registre amb contrasenyes diferents, correu repetit o nickname repetit | Error, sense cap alta duplicada. |
| Login: introduir tres vegades un correu amb format vàlid i contrasenya incorrecta | Després del tercer error apareix reCAPTCHA. |
| Intentar login correcte sense resoldre el captcha | Es rebutja el POST. Resol el captcha i entra; els intents tornen a zero. |
| Recorda'm i obre una nova sessió de navegador mantenint la cookie persistent | El compte es restaura; la BD conserva un hash de 64 caràcters, no el token original. |
| Tancar sessió explícitament | Sessió destruïda, recordatori revocat i cookie caducada. |
| Perfil: canvi de nickname, nom i fitxer PNG/JPEG/WebP de menys de 2 MB | Es veuen dades actualitzades; rebutja un PDF, SVG o fitxer massa gran. |
| Canviar contrasenya amb l'actual correcta | La nova permet accedir; l'anterior no. Els tokens anteriors ja no funcionen. |
| Crear dos comptes i crear/modificar articles del primer | Un altre compte no modifica ni elimina els seus articles, ni canviant l'ID a la URL. |
| Crear més de 5 articles d'un compte; ordenar A-Z i data; cercar per cos | Paginació correcta, mateix filtre al recompte i a les files, URL conserva cerca. |
| Tornar a entrar al mateix compte | Es recuperen preferències i les seves cerques; un altre compte no veu l'historial. |
| Afegir, modificar i eliminar un jugador fictici | La taula i phpMyAdmin reflecteixen les operacions. |
| Contacte amb dades buides, format incorrecte i dades vàlides | Es mostren errors, es conserven les dades, i amb SMTP configurat s'envia el missatge. |
| Admin: llistar, promoure, retirar rol, bloquejar, desbloquejar i eliminar un usuari de prova | El POST redirigeix al llistat actualitzat i mostra el resultat; no es pot eliminar ni bloquejar un admin ni canviar el rol propi. |
| Usuari normal o visitant a `?accio=usuaris` | HTTP 403. |
| Admin que obre `?accio=eliminar-usuari` per GET | HTTP 405; no elimina ningú. |
| Admin que envia un POST sense token CSRF | HTTP 403; cap canvi a la BD. |
| Visitar `/.env`, `/.git/config` (a l'arrel del repo), `/database/esquema.sql`, `/app/bootstrap.php` | HTTP 403/404, mai el contingut dels fitxers. |
| Visitar `?accio=inexistent` o una ruta inexistent | HTTP 404. |
| Aturar i reactivar MySQL al XAMPP | Error 503 mentre està aturat; la web torna a funcionar en reactivar-lo. |
| Copiar els fitxers a l'arrel Backend | La portada i els enllaços funcionen amb la nova ubicació, no depenen de NF1. |

Per comprovar domini de reCAPTCHA, si navegues per `http://localhost/...`, deixa `RECAPTCHA_HOSTNAME="localhost"`. No comparteixis claus ni captures on siguin visibles. Per provar la cookie, tanca totes les pestanyes o elimina **només** la cookie de sessió amb DevTools → Application → Cookies, mantenint la cookie de recordatori.

Per verificar CSRF, usa les eines de desenvolupador amb **la teva aplicació de localhost** i elimina el camp ocult de token abans d'enviar el formulari: ha de fallar sense canviar les dades.

## 3. Abans del lliurament

- [ ] Importació SQL correcta i còpia de seguretat de la BD.
- [ ] Sintaxi i proves del terminal correctes.
- [ ] Login normal, reCAPTCHA, perfil i compte administrador verificats.
- [ ] SMTP verificat si es disposa de credencials.
- [ ] Cap secret a Git ni a les captures.
- [ ] Home i login revisats a l'escriptori i en mòbil.
- [ ] README i esquema revisats.

Aquest document és un pla de proves, no un registre de proves ja executades.

## Comprovacions estàtiques efectuades sobre el lliurable

S'han comprovat les referències de PHP a fitxers, la presència de les nou taules i de les sis fitxes SQL amb imatges existents, els camps CSRF als formularis POST, la conservació dels fitxers WebP i la sintaxi dels fitxers JavaScript originals amb `node --check`. La versió sense AJAX elimina el fitxer usuaris.js; els formularis d’administració continuen protegits per CSRF. També s'ha revisat que les capçaleres del codi PHP propi contenen l'autor i que el ZIP no inclou cap .env real.

Les proves de la base de dades definitiva i l’administrador han finalitzat sense errors al XAMPP. Després de simplificar l’administració, cal repetir la prova del terminal i les proves de navegador, especialment els formularis de l’admin, reCAPTCHA, cookies i SMTP.
