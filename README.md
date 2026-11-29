# Desenvolupament web en entorn servidor — DAW2

Repositori de pràctiques de l'assignatura **M0613 — Desenvolupament web en entorn servidor**, del segon curs del cicle formatiu de grau superior de **Desenvolupament d'Aplicacions Web (DAW)**.

## Objectiu

Aquest repositori recull les pràctiques i els exercicis que vaig fent durant el curs per aprendre PHP i el desenvolupament d'aplicacions web en entorn servidor.

L'objectiu és posar en pràctica els conceptes treballats a classe, entendre com funciona el codi i anar millorant l'organització dels projectes.

Cada pràctica té la seva pròpia carpeta i un fitxer de documentació (`README1.md`, `README2.md` o `README3.md`) on explico els objectius, l'estructura dels fitxers, els conceptes treballats i les instruccions per executar-la.

Les pràctiques P01, P02 i P03 formen part de l’evolució de **RAS Football**, un projecte web que incorpora progressivament noves funcionalitats: contacte, gestió esportiva i notícies. Mantinc les versions de cada pràctica per poder consultar-ne l’evolució.

També utilitzo Git i GitHub per guardar els canvis i poder consultar l'evolució de cada activitat.

## Entorn de treball

Les eines i tecnologies que utilitzo són:

- **Llenguatges:** PHP, HTML i CSS.
- **Editor:** Visual Studio Code.
- **Servidor local:** XAMPP amb Apache.
- **Base de dades:** MySQL/MariaDB, quan la pràctica ho requereixi.
- **Accés a dades:** PDO (PHP Data Objects).
- **Administració de bases de dades:** phpMyAdmin.
- **Control de versions:** Git i GitHub.
- **Llibreries:** PHPMailer per a l'enviament de correus electrònics.

## Organització del repositori

```text
Backend/
├── README.md
├── .gitignore
└── NF1/
    ├── apuntsClasse/
    ├── P01/
    │   └── README1.md
    ├── P02/
    │   └── README2.md
    ├── P03/
    │   └── README3.md
    └── PrjF1/
```

- `README.md`: informació general del repositori.
- `.gitignore`: indica quins fitxers no s'han de pujar a GitHub, com ara configuracions privades i fitxers temporals.
- `NF1/`: conté les activitats del primer nucli formatiu.
- `apuntsClasse/`: apunts i exemples treballats a classe.
- `P01/`, `P02/` i `P03/`: carpetes de les diferents pràctiques.

L'estructura s'anirà ampliant a mesura que treballem nous continguts i activitats.

## Estat de les pràctiques

| Pràctica | Tema | Estat |
| --- | --- | --- |
| [P01](NF1/P01/README1.md) | Formulari de contacte amb PHP, validacions i PHPMailer | Completada i provada |
| [P02](NF1/P02/README2.md) | Connexions PDO, MVC i CRUD de jugadors | Completada i provada |
| [P03](NF1/P03/README3.md) | Articles, paginació i integració | Funcionalitats principals completades i provades |
| PrjF1 | Validació d’usuaris i registre de sessions | Pendent de desenvolupar |

### P01 — Formulari de contacte amb PHP i PHPMailer

En aquesta pràctica he creat un formulari amb els camps nom, correu electrònic i missatge.

El formulari valida les dades amb PHP, mostra els errors quan algun camp és incorrecte i conserva els valors introduïts perquè l'usuari els pugui corregir.

També he separat la lògica PHP de la vista HTML i he utilitzat PHPMailer per enviar els missatges mitjançant SMTP.

He comprovat el funcionament de les validacions i l'enviament real de correus amb Gmail des de l'entorn local de XAMPP.

La pràctica utilitza uns estils CSS amb colors blau, blanc i gris, inspirats en el projecte RAS Football.

La documentació completa es troba al [README de la P01](NF1/P01/README1.md).

### P02 — Connexions PDO i gestió de jugadors

En aquesta pràctica he ampliat RAS Football amb una aplicació de gestió de jugadors connectada a MySQL mitjançant PDO.

He implementat les quatre operacions CRUD:

| Operació | Funcionalitat | Estat |
| --- | --- | --- |
| CREATE | Afegir jugadors | Implementada i provada |
| READ | Consultar jugadors i els seus equips | Implementada i provada |
| UPDATE | Modificar jugadors | Implementada i provada |
| DELETE | Eliminar jugadors | Implementada i provada |

He organitzat el codi seguint el patró MVC (Model-Vista-Controlador):

- **Model:** `JugadorModel.php`, accés a les dades mitjançant PDO i consultes preparades.
- **Vista:** `jugadors.vista.php`, presentació HTML, formularis i missatges.
- **Controlador:** `JugadorController.php`, processament de peticions, validació i coordinació entre model i vista.
- **Punt d'entrada:** `gestio/index.php`, inici de sessió, preparació del token CSRF i càrrega del controlador.

La base de dades `Pt02_Rasen_Medina` conté les taules `equips`, `jugadors`, `entrenadors` i `users`. Els jugadors es relacionen amb els equips mitjançant la clau forana `equip_id`. La taula `users` queda preparada per a futures funcionalitats; encara no s'ha implementat el registre ni l'autenticació d'usuaris.

He incorporat validacions al servidor, consultes preparades, escapament de dades HTML, protecció CSRF als formularis de creació, modificació i eliminació, confirmació abans d'eliminar i registre d'errors tècnics al servidor. Després de les operacions correctes, l'aplicació redirigeix el navegador i mostra un missatge de confirmació.

He comprovat la connexió, el llistat amb els equips, les quatre operacions CRUD, la detecció de DNI duplicats i la sintaxi dels fitxers PHP revisats.

La documentació completa es troba al [README de la P02](NF1/P02/README2.md).

### P03 — Paginació i integració del projecte RAS Football

#### Objectiu

He implementat un sistema de paginació d'articles emmagatzemats en una base de dades MySQL mitjançant PHP i PDO, mantenint les funcionalitats desenvolupades en les pràctiques anteriors.

Aquesta pràctica consolida RAS Football com un projecte evolutiu que integra el formulari de contacte, la gestió de jugadors i la publicació de notícies.

#### Funcionalitats implementades

- Visualització de notícies amb títol i cos.
- Paginació de cinc articles per pàgina.
- Càlcul automàtic del nombre total de pàgines.
- Navegació mitjançant els botons Anterior i Següent.
- Validació del número de pàgina sol·licitat.
- Formulari de creació de nous articles.
- Ordenació dels articles per identificador descendent.
- Integració del formulari de contacte desenvolupat a la P01.
- Integració de les operacions CRUD de jugadors desenvolupades a la P02.
- Capçalera, navegació i peu de pàgina compartits.
- Unificació de les bases de dades del projecte.

#### Base de dades

La pràctica utilitza la base de dades `pt03_rasen_medina`, formada per les taules següents:

| Taula | Finalitat |
|---|---|
| `articles` | Emmagatzematge de les notícies del club. |
| `jugadors` | Informació dels jugadors. |
| `equips` | Informació dels equips. |
| `entrenadors` | Informació dels entrenadors. |
| `users` | Preparació per a la futura autenticació d'usuaris. |

Es conserva la base de dades original de la P02 i s'incorpora un script de migració per traslladar les dades a la base de dades unificada.

#### Conceptes treballats

- Arquitectura MVC.
- Separació de responsabilitats.
- Connexions PDO.
- Consultes SQL preparades.
- `COUNT(*)`, `LIMIT`, `OFFSET` i `ORDER BY`.
- Càlcul de pàgines mitjançant `ceil()`.
- Validació de paràmetres GET i dades POST.
- Sessions PHP i tokens CSRF.
- Protecció contra XSS i injecció SQL.
- Patró POST/Redirect/GET.
- Reutilització de components HTML i CSS.
- Integració progressiva de funcionalitats.

#### Organització de la P03

```text
P03/
├── app/
│   ├── controllers/ArticleController.php
│   ├── models/ArticleModel.php
│   └── funcions.php
├── contacte/                 # Formulari i PHPMailer (P01)
├── database/
│   ├── connexio.php
│   ├── pt03_Rasen_Medina.sql
│   └── migrar_p02.sql
├── gestio/                   # CRUD de jugadors (P02)
├── public/css/estils.css
├── views/
│   ├── articles.vista.php
│   ├── crear.vista.php
│   └── parcials/
│       ├── capcalera.php
│       └── peu.php
├── index.php
└── README3.md
```

Aquest arbre mostra els components principals, no tots els fitxers. El punt d'entrada `index.php` prepara la sessió i el token CSRF i carrega el controlador. El model executa les consultes; el controlador valida les peticions i calcula la paginació; les vistes presenten les dades sense executar SQL. Els parcials permeten reutilitzar la navegació i el peu de pàgina. La gestió de jugadors i les notícies comparteixen la connexió PDO de la P03.

#### Lògica de la paginació

| Concepte | Funció |
| --- | --- |
| `COUNT(*)` | Comptar tots els articles. |
| `ceil($total / 5)` | Arrodonir cap amunt el nombre de pàgines. |
| `($pagina - 1) * 5` | Calcular l'OFFSET, és a dir, els registres que cal saltar. |
| `LIMIT 5` | Recuperar com a màxim cinc articles. |
| `ORDER BY id DESC` | Mostrar primer els articles més recents segons l'identificador. |

Amb els 12 articles inicials, el resultat és de tres pàgines: 5, 5 i 2 articles, amb desplaçaments de 0, 5 i 10 registres. Si no s'indica cap pàgina, es parteix de la primera; el controlador valida el valor rebut per GET i el limita al rang disponible. Els controls Anterior i Següent es desactiven als extrems. Si no hi ha articles, la lògica preveu redirigir al formulari de creació.

#### Comprovacions realitzades

- Paginació inicial de 12 articles i funcionament dels controls de navegació.
- Creació de nous articles i actualització del recompte.
- Funcionament del CRUD de jugadors i del contacte integrat, segons les proves locals realitzades.
- Comprovació de sintaxi dels 19 fitxers PHP propis revisats amb `php -l`.
- Prova XSS: el JavaScript introduït en un article es mostra com a text i no s'executa.
- Rebuig d'una petició de creació no vàlida durant la prova de CSRF.
- Verificació que `contacte/config.php` està ignorat per Git, no està versionat i no apareix a l'historial consultat.

Queda pendent confirmar la redirecció amb una base de dades sense articles en un entorn de proves. Aquestes comprovacions no constitueixen una auditoria completa de seguretat.

La documentació detallada es troba al [README de la P03](NF1/P03/README3.md).

## Seguretat del projecte

| Mesura | Finalitat |
| --- | --- |
| Validació al servidor | Rebutjar dades incorrectes abans de processar-les. |
| Consultes preparades PDO | Evitar que les dades dels usuaris s'interpretin com a instruccions SQL. |
| `htmlspecialchars()` | Escapar les dades en la sortida HTML i reduir el risc de XSS. |
| Tokens CSRF associats a la sessió | Protegir la creació d'articles i les operacions de modificació de dades del CRUD de jugadors. |
| POST/Redirect/GET | Evitar la repetició accidental d'operacions en refrescar la pàgina. |
| Excepcions i registre d'errors | Gestionar errors tècnics sense exposar informació sensible. |
| `.gitignore` | Excloure configuracions privades no versionades. |

La P03 encara no disposa d'autenticació ni d'autorització d'usuaris. Els tokens CSRF no substitueixen el control de permisos. El projecte està pensat per a XAMPP en local, no per publicar-lo directament a Internet. La protecció CSRF i la limitació d'enviaments del contacte, així com un usuari MySQL amb permisos limitats, són millores futures.

## Com executar les pràctiques

Per executar els projectes en local utilitzo XAMPP.

1. Instal·lar XAMPP i tenir PHP disponible.
2. Situar el repositori a la carpeta:

   `C:\xampp\htdocs\PractiquesPHP\Backend\`

3. Iniciar **Apache** des del panell de control de XAMPP.
4. Obrir al navegador la ruta de la pràctica que es vulgui executar.

Per exemple, per accedir a la P01:

`http://localhost/PractiquesPHP/Backend/NF1/P01/`

5. Iniciar MySQL/MariaDB només si la pràctica necessita una base de dades.
6. Consultar el README corresponent de cada pràctica per comprovar si cal alguna configuració addicional.

### Execució de la P01

1. Iniciar Apache.
2. Copiar `NF1/P01/config.php.example` a `NF1/P01/config.php` i configurar localment les credencials SMTP i el destinatari.
3. Obrir `http://localhost/PractiquesPHP/Backend/NF1/P01/`.

### Execució de la P02

1. Iniciar Apache i MySQL des de XAMPP.
2. Importar `NF1/P02/database/Pt02_Rasen_Medina.sql` amb phpMyAdmin.
3. Configurar la connexió local amb MySQL.
4. Obrir `http://localhost/PractiquesPHP/Backend/NF1/P02/gestio/`.

### Execució de la P03 (versió integrada)

1. Iniciar Apache i MySQL des de XAMPP.
2. En una instal·lació nova, importar `NF1/P03/database/pt03_Rasen_Medina.sql` amb phpMyAdmin. L'esquema incorpora les cinc taules i 12 articles ficticis de prova.
3. Si es volen recuperar les dades de la P02, comprovar que la base original existeix i que les quatre taules de gestió de destí estan buides abans d'executar `NF1/P03/database/migrar_p02.sql`. No repetir la migració sobre dades existents. Fer una còpia de seguretat abans de qualsevol importació sobre una base existent.
4. Revisar la configuració PDO de `NF1/P03/database/connexio.php`.
5. Configurar el fitxer SMTP privat `NF1/P03/contacte/config.php` per activar l'enviament de correus, seguint la plantilla i la configuració de la P01.
6. Accedir a l'aplicació:

| Secció | Ruta local |
| --- | --- |
| Notícies | `http://localhost/PractiquesPHP/Backend/NF1/P03/` |
| Jugadors | `http://localhost/PractiquesPHP/Backend/NF1/P03/gestio/` |
| Contacte | `http://localhost/PractiquesPHP/Backend/NF1/P03/contacte/` |

No cal tornar a importar l'esquema ni executar la migració si la base unificada ja està configurada correctament.

### Configuracions privades

Algunes pràctiques necessiten dades de configuració, com ara credencials per connectar-se a un servidor SMTP.

Aquestes dades es guarden en fitxers locals que no es pugen a GitHub.

Per exemple, la P01 inclou el fitxer `config.php.example`, que serveix de plantilla per crear el fitxer privat `config.php`.

El `.gitignore` evita que aquest fitxer de configuració privat s'afegeixi accidentalment al repositori, sempre que no estigui versionat prèviament.

Les credencials de connexió a MySQL també s’han de mantenir fora del repositori quan siguin privades.

## Criteris de treball

Durant les pràctiques intento seguir aquests criteris:

- Separar la lògica PHP de la vista HTML quan sigui possible.
- Organitzar el codi en diferents fitxers segons la seva funció.
- Aplicar MVC per separar l’accés a dades, la lògica i la presentació.
- Utilitzar PDO i consultes preparades per treballar amb bases de dades relacionals.
- Protegir les operacions que modifiquen dades mitjançant tokens CSRF.
- Afegir comentaris que m'ajudin a entendre el funcionament del codi.
- Validar les dades rebudes dels formularis des del servidor.
- Mostrar les dades de manera segura per evitar que s'interpreti codi HTML introduït per l'usuari.
- No publicar contrasenyes ni altres dades privades.
- Utilitzar Git amb missatges de commit que expliquin els canvis realitzats.
- Provar les funcionalitats abans de donar una pràctica per acabada.
- Revisar els requisits dels enunciats de cada activitat.

## Proper pas: PrjF1 — Validació d'usuaris i registre de sessions

La següent fase ampliarà RAS Football amb autenticació i gestió d'usuaris. A partir dels conceptes treballats a classe, els objectius previstos són:

- Formularis de registre i inici de sessió, amb validació al servidor.
- Comprovació de l'existència i unicitat dels comptes.
- Emmagatzematge de contrasenyes amb `password_hash()` i verificació amb `password_verify()`, mai en text pla.
- Gestió de sessions amb `session_start()`, `$_SESSION` i tancament de sessió.
- Control d'accés i de propietat dels articles i de les operacions reservades a usuaris autenticats.
- Continuar aplicant MVC i reutilitzant les funcionalitats de les pràctiques anteriors.

Aquest apartat és una previsió de treball, no una descripció de funcionalitats ja implementades. L'autenticació social i altres ampliacions es valoraran en fases posteriors.

## Autoria

**Rasen Medina** — Alumne de 2n de DAW.

Repositori acadèmic per guardar les pràctiques i seguir el meu aprenentatge en desenvolupament web en entorn servidor.
