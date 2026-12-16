-- Executar una sola vegada després de crear pt05. No modifica pt04.
USE pt05_rasen_medina;
DROP PROCEDURE IF EXISTS migrar_prjf1;
DELIMITER //
CREATE PROCEDURE migrar_prjf1()
BEGIN
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 IF EXISTS(SELECT 1 FROM equips) OR EXISTS(SELECT 1 FROM jugadors) OR EXISTS(SELECT 1 FROM entrenadors) OR EXISTS(SELECT 1 FROM users) OR EXISTS(SELECT 1 FROM articles) OR EXISTS(SELECT 1 FROM remember_tokens) THEN
 SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Desti no buit';
 END IF;
 INSERT INTO equips SELECT * FROM pt04_rasen_medina.equips;
 INSERT INTO jugadors SELECT * FROM pt04_rasen_medina.jugadors;
 INSERT INTO entrenadors SELECT * FROM pt04_rasen_medina.entrenadors;
 -- Copiem els hashes existents, però no els secrets de recuperació ni de sessió.
 INSERT INTO users(id,nickname,fullname,email,password,image_profile,social_provider,admin) SELECT id,nickname,fullname,email,password,image_profile,social_provider,admin FROM pt04_rasen_medina.users;
 -- PrjF1 no tenia data: els articles migrats comparteixen data de migració.
 INSERT INTO articles(id,titol,cos,user_id) SELECT id,titol,cos,user_id FROM pt04_rasen_medina.articles;
 COMMIT;
END //
DELIMITER ;
CALL migrar_prjf1();
DROP PROCEDURE migrar_prjf1;
