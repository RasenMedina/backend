-- Autor: Rasen Medina | P03 - Paginació
-- Base independent: no modifica les dades de la P02.
CREATE DATABASE IF NOT EXISTS `pt03_rasen_medina` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pt03_rasen_medina`;
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(150) NOT NULL,
    cos TEXT NOT NULL
) ENGINE=InnoDB;
-- Dades fictícies opcionals per provar tres pàgines (5 + 5 + 2).
-- Només s'insereixen si la taula és buida.
INSERT INTO articles (titol, cos)
SELECT titol, cos FROM (
 SELECT 'Nova temporada' AS titol, 'El club prepara una nova temporada.' AS cos
 UNION ALL SELECT 'Entrenaments', 'Comencen les sessions de preparació.'
 UNION ALL SELECT 'Futbol base', 'Els equips juvenils tornen al camp.'
 UNION ALL SELECT 'Calendari', 'El club prepara el calendari de partits.'
 UNION ALL SELECT 'Porters', 'Sessió específica de treball amb els porters.'
 UNION ALL SELECT 'Equip femení', 'L’equip prepara el pròxim partit.'
 UNION ALL SELECT 'Instal·lacions', 'Es revisa el material esportiu.'
 UNION ALL SELECT 'Amistós', 'El club organitza un partit amistós.'
 UNION ALL SELECT 'Preparació física', 'Els jugadors treballen la resistència.'
 UNION ALL SELECT 'Afició', 'El club agraeix el suport dels seguidors.'
 UNION ALL SELECT 'Tàctica', 'L’equip practica noves jugades.'
 UNION ALL SELECT 'Jornada de futbol', 'Es prepara una jornada esportiva.'
) AS exemples WHERE NOT EXISTS (SELECT 1 FROM articles);
