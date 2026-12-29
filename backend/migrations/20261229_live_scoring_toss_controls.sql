-- Live scoring controls: toss, scheduled scoring start and score-start timestamp.
-- Run once against the pvct database before using the expanded scorer screen.
ALTER TABLE matches
  ADD COLUMN toss_winner_team_id BIGINT UNSIGNED NULL AFTER team_b_id,
  ADD COLUMN toss_decision VARCHAR(20) NULL AFTER toss_winner_team_id,
  ADD COLUMN scoring_start_at DATETIME NULL AFTER scheduled_at,
  ADD COLUMN score_started_at DATETIME NULL AFTER scoring_start_at;

ALTER TABLE commentaries
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER source_type;
