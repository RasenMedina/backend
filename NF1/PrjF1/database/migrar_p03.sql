-- Autor: Rasen Medina | PrjF1. Migració no destructiva, una sola vegada.
USE pt04_rasen_medina;
DROP PROCEDURE IF EXISTS migrar_p03;
DELIMITER //
CREATE PROCEDURE migrar_p03()
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    START TRANSACTION;
    IF EXISTS (SELECT 1 FROM equips) OR EXISTS (SELECT 1 FROM jugadors)
       OR EXISTS (SELECT 1 FROM entrenadors) OR EXISTS (SELECT 1 FROM articles)
       OR EXISTS (SELECT 1 FROM users) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La base de desti no es buida';
    END IF;
    INSERT INTO equips SELECT * FROM pt03_rasen_medina.equips;
    INSERT INTO jugadors SELECT * FROM pt03_rasen_medina.jugadors;
    INSERT INTO entrenadors SELECT * FROM pt03_rasen_medina.entrenadors;
    -- Els articles antics no tenen propietari; no copiem comptes antics.
    INSERT INTO articles (id,titol,cos) SELECT id,titol,cos FROM pt03_rasen_medina.articles;
    COMMIT;
END //
DELIMITER ;
CALL migrar_p03();
DROP PROCEDURE migrar_p03;
