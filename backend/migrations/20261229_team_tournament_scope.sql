-- Scope teams to a tournament and store the named captain.
-- Run once after the existing PVCT schema. Existing teams are attached to the first tournament for continuity.

ALTER TABLE teams
  ADD COLUMN tournament_id BIGINT UNSIGNED NULL AFTER owner_id,
  ADD COLUMN captain_id BIGINT UNSIGNED NULL AFTER tournament_id,
  ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'active' AFTER contact_number,
  ADD KEY idx_teams_tournament (tournament_id,status),
  ADD KEY idx_teams_captain (captain_id),
  ADD CONSTRAINT fk_teams_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE SET NULL,
  ADD CONSTRAINT fk_teams_captain FOREIGN KEY (captain_id) REFERENCES users(id) ON DELETE SET NULL;

UPDATE teams SET tournament_id=(SELECT id FROM tournaments ORDER BY id LIMIT 1) WHERE tournament_id IS NULL;
UPDATE teams SET captain_id=owner_id WHERE captain_id IS NULL;
