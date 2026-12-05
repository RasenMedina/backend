-- Executar després d'importar l'esquema unificat.
-- Copia les dades originals amb els mateixos IDs; no modifica la P02.
-- Només permet la migració si les quatre taules de destí són buides.
USE `pt03_rasen_medina`;
DROP PROCEDURE IF EXISTS migrar_p02;
DELIMITER $$
CREATE PROCEDURE migrar_p02()
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    START TRANSACTION;
    IF EXISTS (SELECT 1 FROM equips) OR EXISTS (SELECT 1 FROM jugadors)
       OR EXISTS (SELECT 1 FROM entrenadors) OR EXISTS (SELECT 1 FROM users) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Destí no buit: migració cancel·lada';
    END IF;
    -- Primer els equips, perquè els jugadors i entrenadors en depenen.
    INSERT INTO equips (id, nom, ciutat) SELECT id, nom, ciutat FROM pt02_rasen_medina.equips;
    INSERT INTO jugadors (id, nom, cognoms, dni, dorsal, posicio, equip_id)
        SELECT id, nom, cognoms, dni, dorsal, posicio, equip_id FROM pt02_rasen_medina.jugadors;
    INSERT INTO entrenadors (id, nom, cognoms, dni, equip_id)
        SELECT id, nom, cognoms, dni, equip_id FROM pt02_rasen_medina.entrenadors;
    INSERT INTO users (id, nickname, fullname, email, password, image_profile, reset_token, remember_me_token, social_provider, admin, reset_token_expiry)
        SELECT id, nickname, fullname, email, password, image_profile, reset_token, remember_me_token, social_provider, admin, reset_token_expiry FROM pt02_rasen_medina.users;
    COMMIT;
END$$
DELIMITER ;
CALL migrar_p02();
DROP PROCEDURE migrar_p02;
