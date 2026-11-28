# Desenvolupament web en entorn servidor — DAW2

Repositori de pràctiques de l'assignatura **M0613 — Desenvolupament web en entorn servidor**, del segon curs del cicle formatiu de grau superior de **Desenvolupament d'Aplicacions Web (DAW)**.

## Objectiu

Aquest repositori recull les pràctiques i els exercicis que vaig fent durant el curs per aprendre PHP i el desenvolupament d'aplicacions web en entorn servidor.

L'objectiu és posar en pràctica els conceptes treballats a classe, entendre com funciona el codi i anar millorant l'organització dels projectes.

Cada pràctica té la seva pròpia carpeta i un fitxer `README.md` on explico els objectius, l'estructura dels fitxers, els conceptes treballats i les instruccions per executar-la.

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
    └── P03/
        └── README3.md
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
| P03 | Articles i paginació | En desenvolupament |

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

### P03 — Articles i paginació

Aquesta pràctica està en desenvolupament. L'objectiu és ampliar RAS Football amb articles de notícies recuperats de la base de dades, mostrant el títol i el cos de cada article, amb cinc articles per pàgina i navegació Anterior i Següent.

La integració ha de conservar les funcionalitats de contacte i gestió de jugadors de les pràctiques anteriors. La documentació i l'estat de les proves s'actualitzaran quan finalitzi aquesta fase.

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
6. Consultar el `README.md` de cada pràctica per comprovar si cal alguna configuració addicional.

### Execució de la P02

1. Iniciar Apache i MySQL des de XAMPP.
2. Importar `NF1/P02/database/Pt02_Rasen_Medina.sql` amb phpMyAdmin.
3. Configurar la connexió local amb MySQL.
4. Obrir `http://localhost/PractiquesPHP/Backend/NF1/P02/gestio/`.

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

## Autoria

**Rasen Medina** — Alumne de 2n de DAW.

Repositori acadèmic per guardar les pràctiques i seguir el meu aprenentatge en desenvolupament web en entorn servidor.