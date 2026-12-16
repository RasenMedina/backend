-- Autor: Rasen Mediñà i Masdeu
-- Títol: Esquema i actualització de RAS Football
-- Descripció: Creació inicial o migració no destructiva sobre MariaDB (XAMPP).
-- IMPORTANT: fer una còpia de seguretat abans d'importar.


-- Creem la base de dades si encara no existeix.
CREATE DATABASE IF NOT EXISTS `pt05_rasen_medina`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Seleccionem la base de dades amb què treballarem.
USE `pt05_rasen_medina`;

-- ------------------------------------------------------------
-- TAULA 1: EQUIPS
-- Guardem els equips de futbol.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS equips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ciutat VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- TAULA 2: JUGADORS
-- Cada jugador pot pertànyer a un equip.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS jugadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    cognoms VARCHAR(150) NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    dorsal INT DEFAULT NULL,
    posicio VARCHAR(50) NOT NULL,
    equip_id INT DEFAULT NULL,

    -- La clau forana relaciona cada jugador amb un equip.
    -- ON DELETE SET NULL conserva el jugador si s'esborra
    -- l'equip al qual pertanyia.
    CONSTRAINT fk_jugadors_equips
        FOREIGN KEY (equip_id)
        REFERENCES equips(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- TAULA 3: ENTRENADORS
-- Cada entrenador pot estar vinculat a un equip.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS entrenadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    cognoms VARCHAR(150) NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    equip_id INT DEFAULT NULL,

    CONSTRAINT fk_entrenadors_equips
        FOREIGN KEY (equip_id)
        REFERENCES equips(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- TAULA 4: USERS
-- Estructura basada en els camps indicats pel professor.
-- Registre i inici de sessió.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nickname VARCHAR(100) NOT NULL,
    fullname TEXT NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    image_profile MEDIUMBLOB NULL,
    reset_token TEXT DEFAULT NULL,
    remember_me_token TEXT DEFAULT NULL,
    social_provider ENUM(
        '', 'GitHub', 'Google', 'Amazon',
        'Telegram', 'Twitter', 'Reddit', 'Linkedin'
    ) NOT NULL DEFAULT '',
    admin TINYINT(1) NOT NULL DEFAULT 0,
    reset_token_expiry DATETIME DEFAULT NULL,

    UNIQUE KEY uq_users_nickname (nickname),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Taula de notícies i debats.
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(150) NOT NULL,
    cos TEXT NOT NULL,
    -- NULL conserva les notícies antigues sense atribuir-les a un usuari nou.
    user_id INT NULL,
    creat_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_articles_user (user_id, id)
) ENGINE=InnoDB;

-- Tokens independents per dispositiu; mai guardem el secret original.
CREATE TABLE IF NOT EXISTS remember_tokens (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at DATETIME NOT NULL,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Amplia també bases de dades que ja contenen la taula users.
ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS image_mime VARCHAR(20) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS blocked TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE users ADD COLUMN IF NOT EXISTS auth_version INT NOT NULL DEFAULT 1;
ALTER TABLE users ADD COLUMN IF NOT EXISTS social_id VARCHAR(191) NULL;
CREATE UNIQUE INDEX IF NOT EXISTS uq_social_identity ON users(social_provider,social_id);
ALTER TABLE remember_tokens ADD COLUMN IF NOT EXISTS created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- Preferències per compte; les cookies continuen sent útils per als visitants.
CREATE TABLE IF NOT EXISTS user_settings (
    user_id INT PRIMARY KEY,
    ordre VARCHAR(16) NOT NULL DEFAULT 'date-desc',
    per_pagina INT NOT NULL DEFAULT 5,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Historial acotat per usuari. Només s'hi guarden cerques que el mateix usuari ha fet.
CREATE TABLE IF NOT EXISTS search_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tipus VARCHAR(20) NOT NULL,
    terme VARCHAR(150) NOT NULL,
    creat_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_cerca_user (user_id,tipus,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fitxes editorials: separades dels registres administratius (no cal inventar DNIs).
-- JSON guarda una llista de parelles etiqueta/valor de longitud variable.
CREATE TABLE IF NOT EXISTS featured_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipus ENUM('jugadors','entrenadors') NOT NULL,
    titol VARCHAR(150) NOT NULL,
    imatge VARCHAR(200) NOT NULL,
    alt_text VARCHAR(200) NOT NULL,
    dades TEXT NOT NULL,
    descripcio TEXT NOT NULL,
    font_url VARCHAR(1000) NOT NULL,
    font_text VARCHAR(250) NOT NULL,
    UNIQUE KEY uq_fitxa (tipus,titol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fitxes del disseny original. INSERT IGNORE permet repetir l'importació
-- sense sobreescriure canvis fets a les fitxes existents.
INSERT IGNORE INTO featured_profiles(tipus,titol,imatge,alt_text,dades,descripcio,font_url,font_text) VALUES
('jugadors','Pelé','jugadors/pele.webp','Pelé, llegenda del futbol','[["Naixement", "1940"], ["Nacionalitat", "Brasil"], ["Clubs", "Santos FC · New York Cosmos"], ["Partits, minuts, gols i assistències", "Dades pendents d''unificar per competició i font; no es mostren totals no comparables."], ["Títols individuals i col·lectius", "Vegeu el palmarès destacat; recompte total pendent de criteri uniforme."], ["Palmarès destacat", "3 Mundials (1958, 1962 i 1970)"], ["Rècord / fita", "La seva marca històrica són tres Copes del Món, fita única entre els futbolistes masculins."]]','Velocitat, intuïció i una rematada extraordinària. Combinava joc associatiu amb desequilibri individual, era perillós amb tots dos peus i dominava el joc aeri. La seva creativitat va ajudar a convertir el futbol brasiler en un referent mundial.','https://img.odcdn.com.br/wp-content/uploads/2022/12/Pele.webp','Font de la fotografia de Pelé (obre una pestanya nova)'),
('jugadors','Diego Maradona','jugadors/maradona.webp','Diego Armando Maradona, llegenda del futbol','[["Naixement", "1960"], ["Nacionalitat", "Argentina"], ["Clubs", "Argentinos Juniors · Boca Juniors · FC Barcelona · Nàpols · Sevilla · Newell''s Old Boys"], ["Partits, minuts, gols i assistències", "Dades pendents d''unificar per competició i font; no es mostren totals no comparables."], ["Títols individuals i col·lectius", "Vegeu el palmarès destacat; recompte total pendent de criteri uniforme."], ["Palmarès destacat", "Campió del món (1986)"], ["Rècord / fita", "Va liderar l''Argentina al Mundial de 1986 i el Nàpols cap a dos títols de lliga italiana."]]','Esquerrà de control extraordinari, regat curt i una gran visió de joc. Interpretava els espais amb rapidesa i podia superar diversos rivals en una mateixa jugada. Va destacar per la seva personalitat competitiva i la capacitat d''assumir responsabilitats en partits decisius.','https://wallpaperaccess.com/full/2315123.jpg','Font de la fotografia de Maradona (obre una pestanya nova)'),
('jugadors','Lionel Messi','jugadors/messi.webp','Leo Messi, llegenda del futbol','[["Naixement", "1987"], ["Nacionalitat", "Argentina"], ["Clubs", "FC Barcelona · Paris Saint-Germain · Inter Miami"], ["Partits, minuts, gols i assistències", "Dades pendents d''unificar per competició i font; no es mostren totals no comparables."], ["Títols individuals i col·lectius", "Vegeu el palmarès destacat; recompte total pendent de criteri uniforme."], ["Palmarès destacat", "Campió del món (2022) · 8 Pilotes d''Or"], ["Rècord / fita", "Vuit Pilotes d''Or i una Copa del Món amb l''Argentina."]]','Un futbolista amb conducció molt enganxada al peu, canvis de ritme i una lectura excepcional del joc. És golejador i creador d''ocasions alhora. La precisió en la passada, el regat i el xut el converteixen en un dels atacants més complets de la història.','https://static.standard.co.uk/s3fs-public/thumbnails/image/2019/12/07/20/barcelona-mallorca-071919m.jpg','Font de la fotografia de Messi (obre una pestanya nova)'),
('entrenadors','Rinus Michels','entrenadors/michels.webp','Rinus Michels, entrenador llegenda del futbol','[["Naixement", "1928"], ["Nacionalitat", "Països Baixos"], ["Equips entrenats", "Ajax · FC Barcelona · Los Angeles Aztecs · 1. FC Köln · Bayer Leverkusen · selecció dels Països Baixos"], ["Palmarès destacat", "Copa d''Europa de 1971 amb l''Ajax · Eurocopa de 1988 amb els Països Baixos"], ["Total de títols", "Pendent de fixar un criteri homogeni per comptabilitzar les competicions."], ["Rècord / fita", "Va impulsar el futbol total i va portar els Països Baixos a guanyar l''Eurocopa de 1988."]]','Entrenador exigent, disciplinat i amb una gran visió tàctica. Va ser un dels principals impulsors del futbol total, un estil basat en la mobilitat, l''intercanvi de posicions i la pressió col·lectiva. Els seus equips combinaven una preparació física intensa amb una organització tàctica molt avançada. La seva influència va marcar generacions d''entrenadors, especialment Johan Cruyff.','https://ilarge.lisimg.com/image/9099567/1081full-rinus-michels.jpg','Font de la fotografia de Rinus Michels (obre una pestanya nova)'),
('entrenadors','Johan Cruyff','entrenadors/cruyff.webp','Johan Cruyff, entrenador llegenda del futbol','[["Naixement", "1947"], ["Nacionalitat", "Països Baixos"], ["Equips entrenats", "Ajax · FC Barcelona · selecció de Catalunya (partits amistosos)"], ["Palmarès destacat", "Copa d''Europa 1992 amb el FC Barcelona"], ["Total de títols", "Pendent de fixar un criteri homogeni (primer equip, categories i supercopes)."], ["Rècord / fita", "Va conduir el Barça a la seva primera Copa d''Europa i a quatre Lligues consecutives."]]','Entrenador imaginatiu, directe i fidel a les seves idees. Prioritzava la possessió, la creació de triangles i la superioritat numèrica. Donava protagonisme als jugadors tècnics i a l''atac. El seu llegat és central en la identitat futbolística del Barça.','https://thehimalayantimes.com/uploads/imported_images/wp-content/uploads/2015/10/Spain-Soccer-Cruyff-C_time.jpg','Font de la fotografia de Cruyff (obre una pestanya nova)'),
('entrenadors','Pep Guardiola','entrenadors/guardiola.webp','Josep Guardiola, entrenador llegenda del futbol','[["Naixement", "1971"], ["Nacionalitat", "Espanya"], ["Equips entrenats", "FC Barcelona B · FC Barcelona · Bayern de Munic · Manchester City"], ["Palmarès destacat", "Triplet amb el Barça (2009) · triplet amb el Manchester City (2023)"], ["Total de títols", "Pendent de fixar un criteri homogeni (primer equip, categories i supercopes)."], ["Rècord / fita", "Primer tècnic que va completar dos triplets europeus amb clubs diferents."]]','Metòdic, detallista i molt exigent en el posicionament. Els seus equips busquen controlar la pilota i els espais, pressionar després de la pèrdua i construir des del darrere. Adapta els sistemes sense abandonar la idea de joc col·lectiu i associatiu.','https://cdn1.hammers.news/uploads/25/2025/08/GettyImages-1835924252-scaled.jpg','Font de la fotografia de Guardiola (obre una pestanya nova)');

-- Debats inicials. Les files sense propietari són contingut editorial públic.
INSERT INTO articles(titol,cos,user_id) SELECT 'Qui és el millor futbolista de la història?', 'Com comparem jugadors de generacions diferents sense oblidar el context de cada època?', NULL WHERE NOT EXISTS (SELECT 1 FROM articles WHERE titol='Qui és el millor futbolista de la història?');
INSERT INTO articles(titol,cos,user_id) SELECT 'Quin entrenador ha canviat més el futbol?', 'Del futbol total al joc de posició: quina escola ha tingut més influència?', NULL WHERE NOT EXISTS (SELECT 1 FROM articles WHERE titol='Quin entrenador ha canviat més el futbol?');
INSERT INTO articles(titol,cos,user_id) SELECT 'L''onze ideal de tots els temps', 'Tria un sistema de joc i defensa els teus onze titulars.', NULL WHERE NOT EXISTS (SELECT 1 FROM articles WHERE titol='L''onze ideal de tots els temps');
INSERT INTO articles(titol,cos,user_id) SELECT 'Què pesa més: els títols o el talent?', 'Els trofeus són suficients per valorar una trajectòria individual?', NULL WHERE NOT EXISTS (SELECT 1 FROM articles WHERE titol='Què pesa més: els títols o el talent?');
INSERT INTO articles(titol,cos,user_id) SELECT 'Com ha evolucionat el futbol?', 'Parlem de tàctica, preparació física i tecnologia al llarg de les dècades.', NULL WHERE NOT EXISTS (SELECT 1 FROM articles WHERE titol='Com ha evolucionat el futbol?');


-- Equips de mostra per poder provar un alta en una instal·lació buida.
-- No recriem equips que ja tenen el mateix nom.
INSERT INTO equips(nom,ciutat) SELECT 'FC Barcelona','Barcelona' WHERE NOT EXISTS (SELECT 1 FROM equips WHERE nom='FC Barcelona');
INSERT INTO equips(nom,ciutat) SELECT 'Real Madrid','Madrid' WHERE NOT EXISTS (SELECT 1 FROM equips WHERE nom='Real Madrid');
INSERT INTO equips(nom,ciutat) SELECT 'Manchester City','Manchester' WHERE NOT EXISTS (SELECT 1 FROM equips WHERE nom='Manchester City');
