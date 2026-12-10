# P03 — Paginació de RAS Football

Autor: Rasen Medina · 2n DAW

## Objectiu i decisions

Mostrem notícies amb títol i cos, cinc per pàgina, mitjançant PHP, PDO i MySQL. La P02 gestiona jugadors i no disposa d'una taula d'articles; per això incorporem una base unificada amb les taules de P02 i un formulari de creació equivalent al que demana l'enunciat anterior, sense modificar la P02. L'autenticació queda per a PrjF1.

## Estructura MVC

- `index.php`: sessió, token CSRF i càrrega del controlador.
- `database/connexio.php`: connexió PDO amb excepcions.
- `database/pt03_Rasen_Medina.sql`: esquema unificat (cinc taules) i 12 notícies fictícies de prova.
- `app/models/ArticleModel.php`: COUNT, SELECT paginat i INSERT.
- `app/controllers/ArticleController.php`: validació, càlcul de pàgines, redireccions.
- `app/funcions.php`: escapament HTML reutilitzable.
- `views/`: HTML del llistat i del formulari, sense SQL.
- `public/css/estils.css`: estils de RAS Football.
- `contacte/`: formulari de contacte i enviament de correus amb PHPMailer (P01).
- `gestio/`: gestió CRUD de jugadors mitjançant PDO i MVC (P02).
- `views/parcials/capcalera.php`: capçalera i navegació compartides.
- `views/parcials/peu.php`: peu de pàgina compartit.
- `database/migrar_p02.sql`: migració de les dades de la P02 a la base de dades unificada.

## Paginació

`COUNT(*)` recupera el total; `ceil(total / 5)` calcula les pàgines. `OFFSET = (pagina - 1) * 5` indica quants registres saltem. `LIMIT 5` limita els resultats. Ordenem per ID descendent. Validem el GET i limitem la pàgina al rang disponible. Els controls Anterior i Següent es desactiven als extrems. Si la taula és buida, redirigim al formulari.

## Execució

1. Iniciar Apache i MySQL a XAMPP.
2. Importar `database/pt03_Rasen_Medina.sql` a phpMyAdmin.
3. Si les taules de gestió són buides, importar `database/migrar_p02.sql` per copiar les dades de P02 (sense modificar-les).
4. Cal configurar el fitxer SMTP privat per poder enviar correus.
5. Obrir `http://localhost/PractiquesPHP/Backend/NF1/P03/`.

## Comprovacions realitzades a XAMPP

S'han realitzat les proves següents durant el desenvolupament de la pràctica:

- Paginació inicial de 12 articles distribuïts en tres pàgines (5, 5 i 2).
- Funcionament dels botons Anterior i Següent.
- Creació de nous articles i actualització del nombre total de pàgines.
- Integració de la gestió de jugadors de la P02.
- Integració del formulari de contacte de la P01.
- Comprovació de sintaxi dels fitxers PHP mitjançant `php -l`.
- Comprovació de la protecció XSS: el codi JavaScript introduït es mostra com a text i no s'executa.
- Comprovació de la protecció CSRF: el servidor rebutja les peticions amb un token incorrecte.
- Comprovació que el fitxer de configuració SMTP privat està exclòs del repositori mitjançant `.gitignore` i no apareix a l'historial de Git consultat.

Queda pendent comprovar la redirecció al formulari de creació quan no existeix cap article, utilitzant una base de dades de proves per evitar eliminar les dades originals.

## Integració de les pràctiques

La navegació compartida utilitza `views/parcials/capcalera.php` i `peu.php`. El contacte conserva PHPMailer; la gestió de jugadors i els articles comparteixen `database/connexio.php`. La P02 original es conserva. La migració només s’executa amb les quatre taules de gestió de destí buides. El fitxer SMTP privat no s’ha de versionar.

## Seguretat de l'aplicació

Durant el desenvolupament de la pràctica s'han incorporat diferents mesures de seguretat:

- Consultes preparades mitjançant PDO per prevenir la injecció SQL.
- Escapament de les dades HTML mitjançant `htmlspecialchars()` per prevenir atacs XSS.
- Tokens CSRF associats a la sessió per protegir la creació d'articles i les operacions de creació, modificació i eliminació de jugadors.
- Validació de les dades dels formularis al servidor.
- Validació dels paràmetres GET de la paginació.
- Gestió d'excepcions i registre intern dels errors.
- Separació de la lògica, l'accés a dades i la presentació mitjançant MVC.
- Patró POST/Redirect/GET per evitar la repetició accidental de determinades operacions.

### Comprovacions funcionals

S'ha comprovat el funcionament de la paginació, la inserció d'articles, el CRUD de jugadors i el formulari de contacte integrat amb PHPMailer.

Els fitxers PHP propis de la pràctica han superat la comprovació de sintaxi amb `php -l`.

### Futures millores

- Autenticació i registre d'usuaris.
- Emmagatzematge segur de contrasenyes amb `password_hash()`.
- Verificació de contrasenyes amb `password_verify()`.
- Control de permisos i propietat dels articles.
- Protecció CSRF i limitació d'enviaments del formulari de contacte.
- Configuració d'un usuari MySQL amb permisos limitats en un entorn de producció.

Aquestes millores permetran continuar desenvolupant el projecte RAS Football en les pràctiques posteriors.