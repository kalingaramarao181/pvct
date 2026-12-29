-- Player login accounts: six-digit Player ID is the login identity;
-- the registered phone number is the initial password.

ALTER TABLE users
  ADD COLUMN player_id BIGINT UNSIGNED NULL AFTER id,
  ADD UNIQUE KEY uq_users_player_id (player_id);

-- Accounts are provisioned on the first Player ID login with PHP password_hash(),
-- so every phone number receives a valid bcrypt hash.
