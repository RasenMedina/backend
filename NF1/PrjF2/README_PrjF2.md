# PrjF2 — Miscel·lània

**Autor:** Rasen Mediñà i Masdeu · RAS Football

En aquesta fase integro el que ja funciona amb noves preferències dels usuaris, perfil i administració. L'objectiu no és tornar a crear l'aplicació de zero, sinó continuar-la i aprofitar les vistes de l'assignatura d'interfícies.

| Requisit de l'enunciat | Implementació |
|---|---|
| Ordenació d'articles (2 punts) | Data ascendent/descendent, A-Z i Z-A (títol, després cos). |
| Remember me (2 punts) | Token aleatori, hash a BD, cookie persistent de 30 dies. |
| reCAPTCHA (2 punts) | Apareix després de tres errors de login; verificació al servidor abans de comprovar credencials. |
| Editar perfil (1 punt) | Nickname i fullname amb valors actuals, pujada/eliminació d'avatar, canvi de contrasenya amb verificació de l'anterior. |
| Administrador (1 punt) | Llistat amb GET; canvis de rol, bloqueig i eliminació amb formularis POST i redirecció; es conserven articles sense propietari, esborrem tokens i dades de configuració. |
| Barra de cerca (2 punts) | Cercador del catàleg i dels articles; historial en BD per compte i sessió per visitant. |
| Seguretat, comentaris i esquema | Fitxers privats, CSRF, PDO, escapament, sessions, autoria a capçalera i documentació. |

Les funcions anteriors de contacte, CRUD de jugadors, articles i paginació es mantenen. He optat pels formularis PHP normals en l’administració en lloc d’AJAX, sense perdre la funcionalitat dels botons. La BD es crea completa amb database/esquema.sql, sense dependre de les bases de les activitats anteriors. He organitzat el projecte amb app/controllers, app/models, views, public, config i database. Els fitxers PHP comuns reutilitzen BASE_PATH, i BASE_URL permet moure el projecte sense modificar totes les URL.

## Proves i lliurament

Consulta [README.md](README.md) per instal·lar la base, configurar .env i crear el compte admin local. El [pla de proves](docs/PROVES.md) indica les comprovacions necessàries, i [ESQUEMA.md](database/ESQUEMA.md) inclou les relacions. Per a la defensa oral, segueix l'execució des de index.php fins al controlador, la consulta PDO del model i finalment la vista.

No dono per verificats els serveis externs fins que hagi introduït la configuració privada i els hagi provat realment al XAMPP.
