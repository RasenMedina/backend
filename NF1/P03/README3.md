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

## Paginació

`COUNT(*)` recupera el total; `ceil(total / 5)` calcula les pàgines. `OFFSET = (pagina - 1) * 5` indica quants registres saltem. `LIMIT 5` limita els resultats. Ordenem per ID descendent. Validem el GET i limitem la pàgina al rang disponible. Els controls Anterior i Següent es desactiven als extrems. Si la taula és buida, redirigim al formulari.

## Seguretat

Consultes preparades amb paràmetres, validació al servidor, escapament HTML amb `escapar()`, token CSRF en la creació i redirecció després del POST. Les credencials són les locals de XAMPP. No hi ha autenticació ni autorització d'usuaris en aquesta pràctica; no publicar-la com a servei públic.

## Execució

1. Iniciar Apache i MySQL a XAMPP.
2. Importar `database/pt03_Rasen_Medina.sql` a phpMyAdmin.
3. Si les taules de gestió són buides, importar `database/migrar_p02.sql` per copiar les dades de P02 (sense modificar-les).
4. Obrir `http://localhost/PractiquesPHP/Backend/NF1/P03/`.

## Proves pendents de confirmar a XAMPP

- 12 articles: pàgines de 5, 5 i 2.
- Anterior desactivat a la primera; Següent a l'última.
- `?pagina=abc`, `?pagina=0` i `?pagina=999`.
- Afegir un article i comprovar que apareix primer; refrescar sense duplicar.
- Validació de camps i escapament de text HTML.
- En una base de proves buida, comprovar la redirecció al formulari.

La sintaxi PHP es comprova amb `php -l`; les proves amb MySQL local s'han de confirmar abans de donar la pràctica per provada.

## Integració de les pràctiques

La navegació compartida utilitza `views/parcials/capcalera.php` i `peu.php`. El contacte conserva PHPMailer; la gestió de jugadors i els articles comparteixen `database/connexio.php`. La P02 original es conserva. La migració només s’executa amb les quatre taules de gestió de destí buides. El fitxer SMTP privat no s’ha de versionar.
