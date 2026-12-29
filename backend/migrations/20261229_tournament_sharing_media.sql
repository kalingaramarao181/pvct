-- Secure tournament share keys and optional media paths.
ALTER TABLE tournaments
  ADD COLUMN public_registration_key CHAR(64) NULL AFTER slug,
  ADD COLUMN poster_path VARCHAR(255) NULL AFTER description,
  ADD UNIQUE KEY uq_tournament_public_key (public_registration_key);

ALTER TABLE teams ADD COLUMN logo_path VARCHAR(255) NULL AFTER description;

UPDATE tournaments SET public_registration_key=SHA2(CONCAT(UUID(),'-',id,'-',NOW()),256) WHERE public_registration_key IS NULL;
