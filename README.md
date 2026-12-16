# RAS Football — Desenvolupament web en entorn servidor

**Autor:** Rasen Mediñà i Masdeu  
**Curs:** 2n de Desenvolupament d'Aplicacions Web (DAW)  
**Assignatures:** M0613 — Desenvolupament web en entorn servidor i Disseny d'interfícies web.

## 1. Presentació i objectiu

RAS Football és un projecte web acadèmic relacionat amb el futbol. La idea és oferir un espai on consultar informació de jugadors i entrenadors destacats, descobrir la història d'aquest esport i compartir opinions a través d'articles i debats. Més endavant m'agradaria ampliar-lo amb rànquings, filtres i altres funcionalitats.

He anat construint el projecte a partir de les pràctiques de Backend i de les vistes que he desenvolupat a Disseny d'interfícies web. L'objectiu principal és aplicar el que anem aprenent a classe a un mateix projecte i entendre com es relacionen el navegador, el servidor, PHP i la base de dades.

La versió final d'aquesta fase es troba a l'arrel del repositori. La carpeta `NF1/` conserva les versions de les pràctiques anteriors per poder consultar l'evolució del codi sense modificar-les.

## 2. Evolució de les pràctiques

| Pràctica | Treball realitzat |
|---|---|
| [P01 — Formularis](NF1/P01/) | Formulari de contacte amb HTML i CSS; validació de nom, correu i missatge al servidor; conservació dels camps en cas d'error; escapament HTML i enviament amb PHPMailer. Separació de la vista i la lògica. |
| [P02 — Connexions PDO](NF1/P02/) | Creació de la base de dades relacional amb equips, jugadors, entrenadors i usuaris; connexió amb PDO, claus primàries i foranes, consultes preparades i CRUD de jugadors (crear, consultar, modificar i eliminar). |
| [P03 — Paginació](NF1/P03/) | Primer registre i login, articles amb propietari, llistat amb SELECT i COUNT i paginació amb LIMIT/OFFSET i controls de navegació. |
| [PrjF1 — Validació d'usuaris i registre de sessions](NF1/PrjF1/) | Consolidació del registre i l'inici i tancament de sessió, contrasenyes amb hash, comprovacions de permisos i gestió d'articles vinculats al seu autor. Integració de les funcionalitats anteriors. |
| [PrjF2 — Miscel·lània](NF1/PrjF2/) | Ordenació, preferències, recordatori de sessió, reCAPTCHA després de tres errors, edició del perfil, administració d'usuaris, cerca i historial. Configuració amb .env, proteccions Apache i integració de les vistes Tailwind. |

Cada carpeta és una fotografia del projecte en aquell moment. Els commits de Git permeten seguir el procés de desenvolupament i les correccions.

En aquesta última fase he reunit les funcionalitats en una sola aplicació MVC amb una única base de dades per a la versió final.

## 3. Funcionalitats de la versió actual

- Portada amb fitxes de jugadors i entrenadors destacats, fotografies i informació.
- Cercador de fitxes per nom o altres camps de text i historial de cerques.
- Formulari de contacte amb PHPMailer, validació i missatges d'error.
- Registre, autenticació per correu electrònic, logout i sessions.
- Recorda'm durant 30 dies amb un token revocable.
- reCAPTCHA v2 després de tres intents fallits d'iniciar sessió.
- Gestió del perfil: nickname, nom complet, avatar i canvi de contrasenya.
- Fòrum d'articles amb cerca per títol o cos, paginació, ordenació per data i alfabètica, i preferències de quantitat d'articles.
- Creació, edició i eliminació d'articles propis; gestió CRUD del catàleg administratiu de jugadors.
- Administració de comptes: consultar, assignar o retirar el rol, bloquejar, desbloquejar i eliminar.
- Pàgines d'error HTTP 403, 404, 405, 500 i 503.

Els rànquings complets, els comentaris del fòrum i la recuperació de contrasenya per correu són ampliacions pendents. L'accés amb Google mitjançant HybridAuth és opcional i necessita configurar el proveïdor i validar el flux; no cal per entrar amb el compte local.

## 4. Estructura i organització

```text
Backend/
├── NF1/                     Versions de les pràctiques
├── README.md                Documentació general del projecte
├── .gitignore               Exclusions de Git
├── .htaccess                Configuració i protecció d'Apache
├── .env.example             Plantilla de configuració (sense secrets)
├── index.php                Punt d'entrada
├── app/
│   ├── bootstrap.php        Inicialització i càrrega de dependències
│   ├── routes.php           Encaminador d'accions
│   ├── funcions.php         Funcions comunes
│   ├── session.php          Sessions, permisos i tokens
│   ├── controllers/         Lògica de les peticions
│   ├── models/              Consultes i accés a les dades
│   └── services/            Correu i reCAPTCHA
├── config/                  Lectura del fitxer .env
├── database/
│   ├── connexio.php         Connexió PDO
│   ├── esquema.sql          Creació completa de la BD i dades de mostra
│   └── ESQUEMA.md           Diagrama i relacions
├── views/                   Vistes HTML/PHP i parcials reutilitzables
├── public/                  CSS compilat, JavaScript, imatges i recursos
├── src/                     Fitxer font de Tailwind
├── errors/                  Vistes d'errors HTTP
├── docs/                    Decisions de seguretat i pla de proves
├── tests/                   Proves de sintaxi, funcions i PDO
├── tools/                   Creació de l'administrador de demostració
├── vendor-local/            PHPMailer inclòs per a les proves locals
├── composer.json            Dependències opcionals de PHP
├── package.json             Configuració del desenvolupament CSS
└── package-lock.json        Versions de dependències de Node.js
```

El fitxer `.env` es crea localment a l'arrel. No forma part del repositori.

## 5. Decisions tècniques i justificació

| Decisió | Motiu |
|---|---|
| Patró MVC i punt d'entrada únic | Separar les responsabilitats facilita entendre, provar i mantenir el codi. El controlador valida i coordina; el model consulta la BD; la vista presenta les dades. |
| PDO i consultes preparades | Evita concatenar dades d'usuari a l'SQL i redueix el risc d'injecció. Els camps d'ordenació es trien d'una llista tancada. |
| GET i POST | GET per a consultes, cerques i paginació; POST per a operacions que canvien dades. La redirecció posterior a un POST evita repetir-lo en actualitzar la pàgina. |
| Administració sense AJAX | He prioritzat formularis PHP normals per consolidar els conceptes treballats a Backend. Les operacions continuen verificades al servidor. |
| Una BD completa per a l'aplicació final | Facilita la instal·lació: l'SQL crea les nou taules sense dependre de les bases de dades de les pràctiques antigues. Les versions anteriors es conserven com a referència. |
| Articles amb propietari | Els visitants poden llegir els articles i els usuaris autenticats gestionen els seus. Abans d'editar o eliminar es comprova el propietari al servidor. |
| Eliminació d'usuaris | Conservo les publicacions amb `user_id = NULL` (ON DELETE SET NULL) perquè no es perdin els debats. Ningú més no n'adquireix la propietat. Els tokens, les preferències i l'historial associats s'eliminen per cascada. |
| Contrasenyes i recordatori | Faig servir `password_hash()` i `password_verify()`. Recorda'm utilitza un token aleatori, del qual només es desa el hash a la BD; no conserva la contrasenya. |
| Validació i seguretat | Valido al servidor encara que hi hagi validació HTML/JS. Escapo la sortida amb `htmlspecialchars()`, protegeixo els formularis amb CSRF i comprovo el rol a la BD. |
| Configuració privada i rutes | Les credencials són a `.env`, exclòs de Git i protegit per Apache. `BASE_PATH` s'utilitza per als fitxers i `BASE_URL` per als enllaços; eviten dependre del nom de la carpeta. |

El catàleg de perfils destacats i el CRUD de jugadors són dues funcions diferents. He conservat el DNI del model de pràctiques per exercitar restriccions i validacions, però els registres de prova han de ser ficticis: no cal inventar ni publicar dades personals de futbolistes reals.

### Decisions de disseny

He volgut que la web tingui una identitat visual coherent amb la temàtica futbolística. Utilitzo el blau fosc corporatiu de RAS Football, el blanc i els grisos clars per diferenciar les seccions i mantenir una lectura còmoda. El logotip, la capçalera, el menú i el peu de pàgina són comuns a les vistes.

Les vistes de portada i autenticació parteixen del treball de Disseny d'interfícies amb Tailwind CSS. Les fitxes tenen fotografies i targetes en quadrícula, amb un disseny adaptable a diferents amplades. He volgut prioritzar una navegació senzilla, una jerarquia visual clara, formularis amb etiquetes, text alternatiu a les imatges i focus de teclat visible. Les vistes de gestió mantenen els colors i utilitzen taules i formularis funcionals.

No pretenc que aquesta fase sigui una web de producció acabada; la finalitat és que les funcionalitats es puguin provar i que el disseny i la lògica estiguin integrats.

## 6. Instal·lació pas a pas (Windows / XAMPP)

### 6.1. Requisits

- **XAMPP amb PHP 8.1 o superior**, Apache i MySQL/MariaDB. [Descàrrega de XAMPP](https://www.apachefriends.org/).
- PHP amb extensions PDO MySQL, mbstring, cURL, fileinfo i OpenSSL habilitades.
- Git (opcional si es descarrega un ZIP) i Visual Studio Code (opcional per revisar el codi).

Per executar el projecte no cal Node.js ni Composer: el CSS està compilat i la biblioteca PHPMailer necessària per al correu local està inclosa. Composer és recomanable per actualitzar les dependències i necessari per configurar l'accés social opcional.

### 6.2. Descarregar el projecte

Opció A: des del repositori de GitHub, prémer **Code → Download ZIP**, descomprimir-lo i col·locar el contingut a:

```text
C:\xampp\htdocs\PractiquesPHP\Backend
```

Opció B: amb Git Bash, si Git està instal·lat:

```bash
mkdir -p /c/xampp/htdocs/PractiquesPHP
cd /c/xampp/htdocs/PractiquesPHP
git clone https://github.com/RasenMedina/backend.git Backend
```

Si el repositori és privat, cal que el professor tingui permisos de lectura i iniciï sessió a GitHub amb el compte autoritzat. En aquest cas s'ha de demanar accés a l'autor pel canal de l'assignatura.

Comprovar que `Backend/index.php` es troba directament en aquesta carpeta, no dins d'una segona carpeta creada en descomprimir.

### 6.3. Iniciar el servidor i crear la base de dades

1. Obrir el panell de XAMPP i iniciar **Apache** i **MySQL**.
2. Obrir [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
3. Des de la pàgina inicial de phpMyAdmin, entrar a **Importar**, seleccionar `Backend/database/esquema.sql` i executar-lo.
4. Comprovar que s'ha creat la BD `pt05_rasen_medina` amb aquestes nou taules:

   `equips`, `jugadors`, `entrenadors`, `users`, `articles`, `remember_tokens`, `user_settings`, `search_history` i `featured_profiles`.

El fitxer crea l'estructura completa i incorpora sis fitxes destacades, cinc articles i tres equips de mostra. No cal importar cap altra base. Si ja existeix una BD amb dades, exportar-la abans de fer canvis. L'SQL no elimina taules ni fa migracions automàtiques de columnes d'esquemes antics.

Alternativament, es pot importar des de Git Bash, situant-se dins de Backend:

```bash
/c/xampp/mysql/bin/mysql.exe -u root --default-character-set=utf8mb4 < database/esquema.sql
```

Si MySQL té contrasenya, utilitzar l'opció `-p` i introduir-la quan la demani.

### 6.4. Configurar l'entorn

Copiar `.env.example` a un fitxer nou amb el nom exacte `.env` (sense extensió .txt). Des de Git Bash:

```bash
cp -n .env.example .env
```

Configuració de la base de dades en una instal·lació local habitual de XAMPP:

```ini
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="pt05_rasen_medina"
DB_USER="root"
DB_PASSWORD=""
```

Si la configuració de MySQL és diferent, adaptar els valors. Aquesta configuració root sense contrasenya és només per a l'entorn acadèmic local.

Perquè funcionin els serveis externs:

- **reCAPTCHA:** crear unes claus pròpies de reCAPTCHA v2 de tipus casella per al domini `localhost` a la [consola de reCAPTCHA](https://www.google.com/recaptcha/admin/create). Posar la clau del lloc a `RECAPTCHA_SITE_KEY`, la secreta a `RECAPTCHA_SECRET_KEY` i el domini a `RECAPTCHA_HOSTNAME="localhost"`. Es necessita connexió a Internet. Si no hi ha claus vàlides, els accessos inicials normals estan disponibles, però després de tres errors no es podrà superar el CAPTCHA fins a configurar-lo.
- **PHPMailer:** configurar `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD` i `SMTP_TO`. Per Gmail amb SMTP, es pot utilitzar una contrasenya d'aplicació pròpia si el compte ho permet. No s'ha de posar la contrasenya habitual del compte. Sense configuració SMTP vàlida es poden provar les validacions del formulari, però no el lliurament del correu.
- **Google OAuth (opcional):** deixar les variables `GOOGLE_...` buides si només es vol provar el registre i el login local. Per activar-lo, instal·lar Composer, executar `composer install`, crear un client OAuth per a web i autoritzar l'URI exacta `http://localhost/PractiquesPHP/Backend/index.php?accio=google`. Configurar els tres valors al .env. Cal verificar el flux al proveïdor; no s'inclouen claus ni comptes externs.

No compartir el fitxer .env, les claus o els exports que continguin comptes. Cada persona que prova els serveis externs ha d'utilitzar les seves credencials locals.

### 6.5. Crear l'administrador de demostració

Obrir Git Bash a la carpeta Backend i executar:

```bash
/c/xampp/php/php.exe tools/crear-admin.php --demo
```

Credencials de demostració per revisar la pràctica, només per a localhost:

| Camp | Valor |
|---|---|
| Correu | `admin@rasfootball.test` |
| Contrasenya | `RasDemoAdmin2026!` |

El script genera el hash de la contrasenya i assigna el rol d'administrador. No sobreescriu un compte existent. No s'ha d'utilitzar aquest compte de contrasenya pública si es publica el projecte a Internet.

### 6.6. Obrir el projecte

- [Portada de RAS Football](http://localhost/PractiquesPHP/Backend/)
- [Iniciar sessió o crear compte](http://localhost/PractiquesPHP/Backend/index.php?accio=login)
- [Fòrum d'articles](http://localhost/PractiquesPHP/Backend/index.php?accio=llistar)
- [Gestió de jugadors](http://localhost/PractiquesPHP/Backend/index.php?accio=jugadors) — requereix autenticació.
- [Perfil](http://localhost/PractiquesPHP/Backend/index.php?accio=perfil) — requereix autenticació.
- [Gestió d'usuaris](http://localhost/PractiquesPHP/Backend/index.php?accio=usuaris) — només administrador.
- [Contacte](http://localhost/PractiquesPHP/Backend/index.php?accio=contacte)

Si es canvia la ubicació de la carpeta, cal adaptar l'URL de localhost i, si es configura OAuth, la URI de retorn. No cal modificar tots els enllaços del codi.

## 7. Comprovacions per a l'avaluació

Des de la carpeta arrel del projecte:

```bash
/c/xampp/php/php.exe tests/proves.php --bdd
```

Aquesta comanda revisa la sintaxi PHP, funcions comunes i operacions PDO dins d'una transacció que finalitza amb rollback.

Per fer una demostració al navegador:

1. Obrir la portada, cercar una fitxa i consultar l'historial.
2. Crear un compte fictici i provar els errors de registre i autenticació.
3. Crear sis articles propis. Seleccionar cinc articles per pàgina i comprovar la pàgina següent, l'ordenació i la cerca.
4. Afegir, modificar i eliminar un jugador fictici; comprovar els canvis a phpMyAdmin.
5. Marcar Recorda'm, comprovar la recuperació de sessió i posteriorment tancar-la per revocar el token.
6. Amb reCAPTCHA configurat, fer tres intents fallits i comprovar que el quart accés requereix un CAPTCHA vàlid.
7. Actualitzar les dades del perfil, l'avatar i la contrasenya.
8. Entrar amb l'administrador de demostració, llistar usuaris i gestionar un segon compte de prova. Confirmar que un usuari normal no pot obrir el panell.
9. Amb SMTP configurat, enviar un missatge de contacte i comprovar-ne la recepció.
10. Comprovar que `.env` no és accessible per HTTP i que les rutes inexistents mostren l'error 404.

**Estat de les proves:** s'ha verificat a XAMPP la creació de les nou taules, la connexió PDO, la sintaxi i les proves automatitzades amb resultat sense errors, la creació del compte administrador, la visualització de la portada i l'accés al panell d'administració sense AJAX. Les proves de navegador de tots els botons, de serveis externs i d'autenticació persistent s'han de repetir en l'entorn on s'instal·li el projecte. Aquest README no acredita que aquestes darreres proves s'hagin completat.

## 8. Documentació i configuració de seguretat

- [Esquema de la base de dades](database/ESQUEMA.md)
- [Pla detallat de proves](docs/PROVES.md)
- [Decisions de seguretat i configuració Apache/PHP](docs/SEGURETAT.md)
- [Documentació específica de l'última pràctica](NF1/PrjF2/README_PrjF2.md)

La configuració Apache restringeix l'accés a carpetes internes, fitxers ocults, SQL i credencials; PHP mostra els errors genèrics a l'usuari i conserva els detalls tècnics al servidor. Si una regla no funciona, cal revisar a Apache `AllowOverride` i `mod_rewrite` abans d'eliminar proteccions. Aquesta aplicació és per a ús acadèmic local, no una configuració auditada de producció.

Per modificar el disseny, és opcional instal·lar Node.js i executar `npm ci` i `npm run build` a l'arrel. El resultat CSS compilat ja està al repositori.

## 9. Autoria i contacte

**Rasen Mediñà i Masdeu**, alumne de 2n de DAW.

Si hi ha dificultats per accedir al repositori, configurar l'entorn o provar una funcionalitat, es pot contactar amb mi pel canal habitual de l'assignatura o a través del Moodle del centre. El formulari de contacte del projecte també està disponible si s'ha configurat el servidor de correu.

La biblioteca PHPMailer i altres dependències mantenen l'autoria i les llicències originals. Les fonts de les fotografies i la informació de les fitxes s'indiquen dins del projecte; abans de publicar-lo fora de l'entorn acadèmic caldria revisar-ne els drets i completar les dades pendents.
