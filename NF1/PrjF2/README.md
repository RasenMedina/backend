# RAS Football — Desenvolupament web en entorn servidor

**Autor:** Rasen Mediñà i Masdeu · 2n de DAW  
**Projecte conjunt:** M0613 Desenvolupament web en entorn servidor i Disseny d'interfícies web.

RAS Football és una web per descobrir jugadors i entrenadors que han marcat la història del futbol i compartir articles i debats. El projecte va començar amb un formulari de contacte, i l'he anat ampliant amb una base de dades, gestió de registres, comptes d'usuari, paginació i altres funcions. La portada i la vista d'accés conserven el disseny Tailwind de l'assignatura d'interfícies.

## Estat i evolució del repositori

Cada carpeta de `NF1` al repositori original és una fotografia de l'estat del projecte en aquell moment. La versió integrada és la que es pot instal·lar a l'arrel del repositori. No cal modificar ni esborrar les pràctiques anteriors.

| Activitat | Contingut |
|---|---|
| P01 | Formulari de contacte, validació al servidor, escapament HTML i PHPMailer. |
| P02 | Base de dades relacional, PDO, consultes preparades i CRUD de jugadors. |
| P03 | Registre i login, articles amb propietari, llistat i paginació. |
| PrjF1 | Validació d'usuaris, sessions, control d'accés i integració de funcionalitats. |
| PrjF2 | Ordenació, recordatori de sessió, reCAPTCHA, perfil, administració, historial de cerca, preferències i seguretat. |
| Versió integrada | MVC unificat, portada i login Tailwind, fitxes de futbol dinàmiques i rutes independents de la carpeta. |

## Què permet fer

- Consultar les fitxes destacades de futbolistes i entrenadors, amb fonts i fotografies, i cercar-les per nom, descripció o dades.
- Consultar el fòrum, crear un compte i gestionar els articles propis. Si no hi ha sessió, es veuen els articles públics; amb sessió, el llistat mostra els articles propis.
- Ordenar els articles per data ascendent o descendent, o alfabèticament per títol i cos; seleccionar 5, 10 o 20 articles per pàgina.
- Desar la cerca a la sessió del visitant o a la base de dades del compte; desar les preferències en galetes i, si hi ha usuari, a la seva configuració.
- Iniciar sessió amb correu electrònic i contrasenya, recordar el compte durant 30 dies i validar reCAPTCHA després de tres intents fallits.
- Editar el nom d'usuari, nom complet, avatar i contrasenya (el correu identifica el compte i queda en mode lectura).
- Administrar comptes amb formularis PHP i POST: llistar, promoure, retirar rol, bloquejar, desbloquejar i eliminar. Només accessible als administradors.
- Gestionar jugadors de la BD (alta, modificació, baixa) i enviar el formulari de contacte per SMTP.

Els rànquings, un sistema específic de comentaris dels debats i la recuperació de contrasenya per correu són ampliacions futures. Canviar la contrasenya des del perfil sí que està implementat. L'autenticació social amb Google té integració opcional mitjançant HybridAuth, que requereix configuració externa i proves pròpies.

## Entorn de treball

- PHP 8.1 o superior (recomanat 8.2 o superior), HTML, JavaScript i CSS.
- Apache i MariaDB de XAMPP, phpMyAdmin per importar l'esquema.
- PDO MySQL, mbstring, cURL, fileinfo i OpenSSL habilitats.
- Visual Studio Code, Git i GitHub.
- Tailwind CSS compilat, PHPMailer i (opcionalment) Composer/HybridAuth.

## Estructura

```text
RAS Football/
├── index.php                 Punt d'entrada
├── .env.example              Plantilla de configuració (sense secrets)
├── .gitignore
├── .htaccess
├── app/
│   ├── bootstrap.php         BASE_PATH, BASE_URL i dependències
│   ├── routes.php            Encaminador d'accions
│   ├── funcions.php          Escapament, validacions i URL
│   ├── session.php           Sessions, CSRF, permisos, recordatori
│   ├── controllers/          Lògica de les peticions
│   ├── models/               Accés a dades PDO
│   └── services/             SMTP i reCAPTCHA
├── config/env.php            Lectura del fitxer .env
├── database/
│   ├── connexio.php
│   ├── esquema.sql           Instal·lació completa de la base de dades
│   └── ESQUEMA.md            Diagrama de dades
├── views/                    Vistes HTML/PHP
│   └── parcials/             Capçalera, peu i targetes reutilitzables
├── public/
│   ├── assets/images/        Logotip i fotografies
│   ├── css/                  Tailwind compilat i estils complementaris
│   └── js/                   Validació al navegador
├── errors/                   Plantilla i pantalles HTTP
├── src/input.css             Font de Tailwind
├── vendor-local/PHPMailer/   Biblioteca original del professor
├── tools/crear-admin.php      Alta explícita d'un compte demo
├── tests/proves.php            Sintaxi i proves de funcions/PDO
├── docs/                      Proves i decisions de seguretat
├── composer.json              Dependències opcionals
├── package.json
└── package-lock.json
```

La carpeta `NF1/` amb les pràctiques històriques només es conserva a l'arrel del repositori original; no forma part del ZIP d'aquesta versió.

## Instal·lació i execució local

### 1. Preparar la carpeta

Guarda una còpia del projecte antic i dels secrets locals **fora de htdocs i fora del repositori**. Si ja hi ha dades, exporta la base de dades des de phpMyAdmin abans de fer canvis.

Extreu el contingut del ZIP dins d'una carpeta buida, per exemple:

```text
C:\xampp\htdocs\PractiquesPHP\Backend\NF1\PrjF2
```

L'arxiu `index.php`, `.htaccess` i les carpetes del projecte han de quedar directament dins d'aquesta carpeta, sense un nivell extra. Les carpetes antigues `gestio/` i `contacte/` ja no són necessàries: la lògica és a controllers, models, services i views. No esborris la còpia fins que les proves siguin correctes.

### 2. Instal·lar la base de dades

1. Obre XAMPP i inicia Apache i MySQL.
2. Entra a [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
3. A la pàgina inicial de phpMyAdmin, tria **Importar**, selecciona `database/esquema.sql` i executa el fitxer. El mateix script selecciona `pt05_rasen_medina`.
4. Comprova que existeixen les nou taules indicades a [l'esquema](database/ESQUEMA.md), les sis fitxes destacades, cinc articles inicials i tres equips en una instal·lació nova.

El fitxer `esquema.sql` crea tota l'estructura des de zero amb `CREATE DATABASE IF NOT EXISTS` i `CREATE TABLE IF NOT EXISTS`. No necessita cap base de dades d'una pràctica anterior, ni elimina taules o registres. Es pot repetir si les taules existents coincideixen amb l'esquema, però no és una migració de columnes d'una versió antiga. Si tens dades anteriors que vols conservar o una taula incompatible, fes una còpia i planifica una migració abans de substituir res. En cas d'error SQL, no continuïs: comprova el missatge i la connexió amb la BD.

El projecte final utilitza una sola base de dades, `pt05_rasen_medina`. Les bases de les pràctiques antigues són independents i no cal importar-les per executar la versió final.

### 3. Variables d'entorn

Copia `.env.example` a `.env`. Si ja tenies un fitxer .env, recupera els valors de la còpia privada sense sobreescriure'ls. La configuració de BD local per defecte és `127.0.0.1:3306`, usuari `root`, contrasenya buida i base `pt05_rasen_medina`, tal com demana l'activitat. En un altre entorn canvia les credencials.

- **reCAPTCHA v2 – casella de selecció:** registra localhost al panell de Google, posa la clau pública a `RECAPTCHA_SITE_KEY`, la secreta a `RECAPTCHA_SECRET_KEY` i `RECAPTCHA_HOSTNAME="localhost"`. No posis aquest últim valor si accedeixes per un altre host: canvia'l pel domini registrat.
- **SMTP:** trasllada els valors del config de contacte antic a `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD` i `SMTP_TO`. Per Gmail, utilitza la contrasenya d'aplicació, no la contrasenya del compte. No tornis a copiar un config amb dades privades.
- **Important:** `.env` no es puja a Git. La plantilla sí. Prova que `http://localhost/PractiquesPHP/Backend/NF1/PrjF2/.env` retorna 403 o 404 abans de lliurar.

La configuració real mai s'ha d'enganxar al README. Les credencials de demostració acadèmica següents són un cas diferent.

### 4. Crear l'usuari administrador de demostració

Obre Git Bash dins de la carpeta nova i executa:

```bash
/c/xampp/php/php.exe tools/crear-admin.php --demo
```

Compte de demostració **només per a entorn local** (no està precreat al SQL):

| Camp | Valor |
|---|---|
| Correu | `admin@rasfootball.test` |
| Contrasenya | `RasDemoAdmin2026!` |

El script crea el hash amb PHP i assigna `admin=1`. No sobreescriu un compte existent. Si el correu de demo ja està ocupat amb altres dades, el script avisa. En una web pública no s'ha d'activar aquest compte de contrasenya coneguda; crea un administrador privat amb credencials pròpies i no les publiquis.

### 5. Obrir i provar

- Portada: [http://localhost/PractiquesPHP/Backend/NF1/PrjF2/](http://localhost/PractiquesPHP/Backend/NF1/PrjF2/)
- Autenticació: `index.php?accio=login`
- Fòrum/articles: `index.php?accio=llistar`
- Gestió: `index.php?accio=jugadors`
- Administració: `index.php?accio=usuaris`
- Perfil: `index.php?accio=perfil`
- Contacte: `index.php?accio=contacte`

Proves des del terminal:

```bash
/c/xampp/php/php.exe tests/proves.php --bdd
```

Per als passos del navegador consulta [PROVES.md](docs/PROVES.md). Les proves de navegador són necessàries per validar reCAPTCHA, SMTP, cookies, administració i els estils.

### 6. Moure la versió final a l'arrel del repositori

Un cop verificat que funciona, copia **el contingut** del projecte a `C:\xampp\htdocs\PractiquesPHP\Backend\`, sense tocar `.git/` ni `NF1/`. Si el repositori ja tenia un .gitignore, conserva també les seves regles d'exclusió necessàries. Configura un .env local a l'arrel, no el pugis a Git.

Obre [http://localhost/PractiquesPHP/Backend/](http://localhost/PractiquesPHP/Backend/). El codi calcula BASE_PATH i BASE_URL dinàmicament, de manera que no cal editar les rutes. Les galetes tenen noms separats per instal·lació; pot ser necessari tornar a iniciar sessió. Les dues instal·lacions comparteixen la base de dades si tenen el mateix DB_NAME.

## Decisions que he pres

**MVC.** El navegador fa peticions a index.php. L'encaminador selecciona un controlador d'una llista tancada. El controlador valida dades i demana al model la informació; el model parla amb MySQL amb PDO. La vista només presenta els resultats. Les funcions comunes i els parcials eviten duplicar codi.

**Administració sense AJAX.** El controlador consulta els usuaris amb GET i executa els canvis amb formularis POST. Comprovo rol, token CSRF, identificador i operació al servidor. Després aplico POST/Redirect/GET per evitar repetir els canvis quan es recarrega la pàgina. He optat per aquesta implementació perquè treballa els conceptes de PHP i MVC que s’estudien ara mateix.

**Conservar articles.** Si un administrador elimina un usuari, la clau forana deixa el propietari de l'article a NULL. Així no es perd el coneixement publicat i ningú pot apropiar-se de l'article; no mostrem l'adreça de correu o el nom del compte eliminat. Els seus tokens, historial i preferències s'eliminen per cascada. El projecte no ha de contenir dades personals reals en articles o DNIs de prova.

**Recorda'm.** No recordo la contrasenya. Creo un token aleatori, l'envio en una cookie i guardo només un hash a la BD. Té caducitat, es pot revocar i està associat al compte. Quan canvia la contrasenya, el rol o l'estat, s'invaliden els recordatoris i sessions anteriors.

**Preferències.** Un POST vàlid és el canvi explícit; si no n'hi ha, un compte recupera les preferències de la BD, seguides de la cookie local i, si no hi ha res, els valors per defecte. Això evita que la configuració d'un usuari depengui del dispositiu.

**Disseny i dades.** Les fitxes de llegendes procedeixen de la portada original, ara emmagatzemades a featured_profiles i mostrades amb el mateix patró de targetes Tailwind. Els registres administratius de jugadors i entrenadors són independents: no cal inventar DNIs de persones reals. Les notícies i els debats de mostra es guarden a articles.

**Seguretat.** Les consultes preparades prevenen la injecció SQL. L'escapament evita que s'executi HTML d'usuaris. Els formularis POST inclouen CSRF. Les sessions tenen galetes protegides, regeneració d'ID i caducitat. Els permisos es validen al servidor i el fitxer .htaccess restringeix l'accés directe a dades sensibles. Vegeu [SEGURETAT.md](docs/SEGURETAT.md).

## Desenvolupament del disseny (opcional)

El CSS està compilat, per tant no cal Node.js per executar PHP. Per modificar els estils Tailwind:

```bash
npm ci
npm run build
# o npm run dev durant el disseny
```

Es conserven el logotip, les fotografies, atribucions, focus visible, salt al contingut, quadrícules responsives i colors blau, blanc i gris originals. El CSS addicional està limitat a les vistes de formularis i taules.

## Autenticació social opcional (HybridAuth)

No és necessària per provar les funcionalitats puntuades de l'enunciat. Per activar-la:

1. Instal·la Composer i executa `composer install` a la carpeta del projecte.
2. A Google Cloud crea un client OAuth per a aplicació web, configura la pantalla de consentiment i, si cal, afegeix el teu compte de proves.
3. Autoritza l'URI de retorn exacta, p. ex. `http://localhost/PractiquesPHP/Backend/NF1/PrjF2/index.php?accio=google`.
4. Desa l'identificador, secret i URI de retorn a `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` i `GOOGLE_CALLBACK` al .env. Si mous el projecte, actualitza també l'URI autoritzada.
5. El botó apareix al login quan la configuració i el vendor existeixen. Prova l'accés i un compte amb correu ja registrat.

Si el correu ja existeix amb login local, no es fusionen automàticament els comptes: cal entrar amb el mètode original. El codi prioritza un identificador de proveïdor estable i verifica el correu retornat. El servei extern necessita les teves credencials i connexió; el flux no està verificat en el teu entorn.

## Recursos i autoria

- [Esquema de dades](database/ESQUEMA.md)
- [Requisits de la pràctica](README_PrjF2.md)
- [Pla de proves](docs/PROVES.md)
- [Seguretat](docs/SEGURETAT.md)

Codi del projecte acadèmic: **Rasen Mediñà i Masdeu**. Les dependències externes mantenen els autors i les llicències originals. Les fotografies provenen dels recursos del disseny i cada fitxa conserva les seves atribucions. Abans d'una publicació real cal revisar les llicències d'imatges.
