# PrjF2 — Miscel·lània | RAS Football

Autor: Rasen Medina · 2n DAW

## Instal·lació (XAMPP)

1. Fes una còpia de seguretat del repositori i exporta pt04 des de phpMyAdmin. No cal esborrar cap base de dades.
2. Copia la carpeta NF1/PrjF2 del paquet a Backend/NF1. Substitueix només README.md i .gitignore de l'arrel després de revisar-los.
3. Engega Apache i MySQL. A phpMyAdmin importa primer `database/pt05_Rasen_Medina.sql` (crea la base i sis taules). Després selecciona pt05_rasen_medina i importa `database/migrar_prjf1.sql` una sola vegada. La migració exigeix destí buit i origen pt04 existent. Si falla, no repeteixis sense revisar l'error.
4. Copia localment `PrjF1/contacte/config.php` a `PrjF2/contacte/config.php`. No el pugis a Git.
5. Crea `config/config.php` a partir de `config/config.php.example`. A la consola de Google reCAPTCHA registra localhost amb reCAPTCHA v2 checkbox, i posa les claus corresponents. Activa cURL, mbstring i pdo_mysql a PHP. Sense claus vàlides, després de tres errors de login el CAPTCHA bloqueja l'accés (no hi ha bypass).
6. Obre http://localhost/PractiquesPHP/Backend/NF1/PrjF2/index.php . La ruta de cookies està definida a app/session.php; adapta-la si canvies la ruta d'instal·lació.
7. Registra dos comptes de prova. Promou només el compte destinat a administrador a phpMyAdmin, seleccionant pt05:

```sql
UPDATE users SET admin=1 WHERE email='admin@example.com';
```

Substitueix el correu per l'adreça real del compte de prova. No utilitzis credencials reals en captures o commits.

## Arquitectura i justificació

- `index.php`: controlador frontal, distribueix les accions. `ArticleController.php` valida preferències (POST > cookie > defecte), cerca GET i calcula pàgines. `ArticleModel.php` comparteix filtres entre COUNT i SELECT; ORDER BY usa una llista tancada, LIMIT/OFFSET són enters i LIKE utilitza paràmetres. La cerca és sobre títol i cos, no sobre camps de jugadors que no existeixen al nostre esquema.
- `app/session.php`: sessió separada de PrjF1, regeneració d'ID, CSRF, tokens aleatoris de 32 bytes (64 caràcters hexadecimals), hash SHA-256 a la BD i cookie HttpOnly/SameSite=Lax/Secure amb HTTPS. Caducitat de 30 dies; logout revoca el token del dispositiu. Si la sessió expira per inactivitat, el recordatori vàlid permet recuperar-la. Eliminar el compte elimina els tokens amb ON DELETE CASCADE i les sessions es comproven a cada petició.
- `AuthController.php`, `captcha.php`, `auth.vista.php`: comptador de tres errors de login per sessió, verificació remota abans de comprovar credencials, claus separades, reset del comptador quan l'autenticació té èxit. El comptador per sessió és didàctic, no un límit robust contra força bruta distribuïda.
- `AdminController.php`, `UserModel.php`, `usuaris.vista.php`, `public/js/usuaris.js`: llista i eliminació AJAX amb fetch i JSON; 401 sense sessió, 403 sense rol o CSRF vàlid. El model impedeix eliminar admins; textContent evita interpretar HTML. No es retornen contrasenyes ni tokens. Els articles de comptes eliminats queden sense propietari (ON DELETE SET NULL), com a PrjF1.
- `database/`: esquema independent i migració transaccional. PrjF1 no tenia data de creació dels articles: els migrats reben la data de migració, amb ID com a desempat. No inventem dates històriques. Les preferències duren un any; Recorda'm és optatiu i desmarcat per defecte.
- `contacte/`, `gestio/`: funcionalitats heretades; no es modifiquen les pràctiques anteriors.

## Proves manuals abans d'entregar

- [ ] Importació i recompte de les sis taules; comparar pt04 i pt05.
- [ ] Ordenacions A-Z, Z-A, dates; 5/10/20 articles i persistència de cookies.
- [ ] Cerca existent, buida, sense resultats, amb apòstrof i paginació; provar XSS.
- [ ] Registre, duplicats, login, logout, CRUD propi i denegació d'accés a articles aliens.
- [ ] Recorda'm: tancar navegador o eliminar només cookie de sessió; recuperar compte. Logout: comprovar que desapareix el token de BD. Provar token caducat i compte eliminat.
- [ ] Tres errors de login; CAPTCHA absent o incorrecte denegat, vàlid permet continuar. Provar claus i connexió amb Google.
- [ ] Admin: llistar, eliminar un compte de prova, impedir eliminar admins; usuari normal i anònim no poden accedir als endpoints directament.
- [ ] Contacte SMTP i CRUD de jugadors.

## Abast i limitacions pendents

El ZIP original de PrjF1 no implementava canvi de contrasenya, baixa/bloqueig de compte ni OAuth real. Els apunts PrjF2 descriuen revocació també en aquests fluxos: cal implementar-los i provar-los si són obligatoris a l'enunciat complet. No s'han incorporat @ToDo ni QR Manager, que apareixen com a enllaços del projecte del professor. No s'ha verificat una rúbrica separada de les captures. No és una aplicació de producció: falta limitació persistent d'intents, rotació de tokens i usuari MySQL de permisos mínims. Proves reals de MySQL, Google i SMTP pendents a XAMPP.

## Defensa oral

Explica per què GET és adequat per cercar, per què POST i CSRF protegeixen operacions de canvi, per què un hash de token no és una contrasenya, per què ORDER BY necessita llista blanca, i per què ocultar un botó no és autorització. Diferencia cookie de sessió, cookie de preferències i cookie persistent.
