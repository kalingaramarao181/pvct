-- Reusable player identity for future team registrations.
ALTER TABLE players
  MODIFY COLUMN dob DATE NULL,
  ADD COLUMN age TINYINT UNSIGNED NULL AFTER dob,
  ADD COLUMN player_code CHAR(6) NULL AFTER id,
  ADD COLUMN photo_path VARCHAR(255) NULL AFTER email,
  ADD UNIQUE KEY uq_player_code (player_code);

UPDATE players SET player_code=LPAD(id,6,'0') WHERE player_code IS NULL;
