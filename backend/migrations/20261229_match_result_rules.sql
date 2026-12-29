ALTER TABLE matches
  ADD COLUMN result_type VARCHAR(20) NULL AFTER status,
  ADD COLUMN winner_team_id BIGINT UNSIGNED NULL AFTER result_type,
  ADD COLUMN result_note VARCHAR(255) NULL AFTER winner_team_id,
  ADD KEY idx_matches_winner_team (winner_team_id);
