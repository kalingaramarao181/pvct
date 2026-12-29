-- Recoverable drafts for public tournament team registration.
CREATE TABLE IF NOT EXISTS pvct_public_registration_drafts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  draft_key CHAR(64) NOT NULL,
  tournament_id BIGINT UNSIGNED NOT NULL,
  payload LONGTEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_public_draft_key (draft_key), KEY idx_public_draft_tournament (tournament_id,status),
  CONSTRAINT fk_public_draft_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
