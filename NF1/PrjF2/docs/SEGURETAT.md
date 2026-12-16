# Decisions de seguretat i configuració

**Autor:** Rasen Mediñà i Masdeu

## PHP i Apache

En un XAMPP instal·lat localment, comprovo a `C:\xampp\apache\conf\httpd.conf` que el directori `htdocs` permet `AllowOverride All` (o els overrides necessaris) i que `rewrite_module` està carregat. Reinicio Apache després de modificar la configuració. Si apareix HTTP 500 per una directiva, consulto els logs d'Apache, no elimino la protecció.

El fitxer `.htaccess` defineix el DirectoryIndex, prohibeix llistar directoris, denega fitxers ocults (inclosos els secrets), SQL i carpetes internes, i envia les rutes inexistents a l'error 404. Cada carpeta privada també té la seva pròpia protecció. Els errors de l'aplicació 403, 404, 405, 500 i 503 tenen una plantilla; els que Apache intercepta directament tenen missatges propis. 313 no és un codi HTTP estàndard.

A `C:\xampp\php\php.ini`, confirmo `allow_url_include=Off`, `session.use_only_cookies=1`, `session.use_strict_mode=1`, `session.cookie_httponly=1`; habilito PDO MySQL, mbstring, cURL, fileinfo i OpenSSL. El codi activa Secure a les cookies si la petició és HTTPS. No forço HTTPS al localhost perquè pot trencar un entorn escolar que només té HTTP. En publicar, el servidor ha de fer la redirecció HTTPS, l'autenticació de carpetes si és necessària, la configuració del domini canònic i els redirects 301 de les URL que canviïn.

La protecció contra hotlinking depèn del domini de producció i no està activada en local: un bloqueig basat en Referer pot impedir usos legítims i no substitueix els permisos. A producció l'administrador pot establir regles de Referer només com a mesura addicional.

## Protecció a l'aplicació

| Risc | Mesura |
|---|---|
| Injecció SQL | PDO, prepare/execute i bindValue amb paràmetres; ORDER BY en una llista tancada. |
| XSS | escapar() en la sortida HTML; textContent per a les dades AJAX; enllaços de les fitxes només HTTPS. |
| CSRF | Token aleatori desat a la sessió i validat en totes les mutacions POST. |
| Fixació de sessió | session_regenerate_id(true) al login; cookies HttpOnly, SameSite=Lax i Secure si HTTPS. |
| Sessió caducada o compte bloquejat | 40 minuts d'inactivitat i 8 hores de sessió (recordatori explícit pot tornar a autenticar). Validació de User-Agent i auth_version a la BD. |
| Robatori de credencials | password_hash/password_verify; no es desa cap contrasenya en text pla a la BD. |
| Recorda'm | Token aleatori per navegador, hash SHA-256 a la BD, caducitat de 30 dies; revocació al logout, bloqueig, canvi de rol, eliminació o canvi de contrasenya. |
| Intents fallits | reCAPTCHA v2 després de tres errors per sessió; verificació al servidor amb Google. |
| Accés indegut | Comprovacions de sessió al controlador i de propietat en les consultes; administrador comprovat a la BD per petició. |
| Fitxers | Imatges de perfil amb límit de mida i tipus MIME, emmagatzemades com a BLOB i servides amb Content-Type i nosniff. |
| Secrets | .env ignorat i bloquejat per HTTP; errors tècnics al servidor. |

La configuració és acadèmica, no una auditoria de producció. En producció caldrien límits d'intents persistents per compte/IP, estratègia de monitoratge i revocació/rotació més completa, HTTPS obligatori, usuaris de BD amb permisos mínims, gestió de privacitat i dependències actualitzades. No es fan comprovacions d'IP per fixar sessions perquè pot canviar legítimament. El CRUD compartit de jugadors segueix accessible als usuaris autenticats, com en la versió anterior: només dades fictícies, especialment el camp DNI.

## Fonts tècniques

- Google reCAPTCHA: https://developers.google.com/recaptcha/docs/verify
- PHP Session Management: https://www.php.net/manual/en/features.session.security.management.php
- Apache Security Tips: https://httpd.apache.org/docs/2.4/misc/security_tips.html
- Apache ErrorDocument: https://httpd.apache.org/docs/2.4/mod/core.html#errordocument
- HybridAuth: https://hybridauth.github.io/developer-ref-user-authentication.html

La còpia de PHPMailer que venia del professor és la versió 6.1.7. Es conserva amb els autors i la llicència originals per facilitar les proves locals sense Composer; per desplegar, instal·lar i mantenir una versió corregida amb Composer. Es prioritza l'autoload de Composer si està disponible.
