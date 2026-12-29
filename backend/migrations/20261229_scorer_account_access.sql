-- Dedicated scorer account for local PVCT development.
-- Login: scorer@pvct.local
-- Password: PVCT@Scorer2027

INSERT INTO users (name,email,phone,password_hash,language,status)
VALUES ('PVCT Match Scorer','scorer@pvct.local',NULL,'$2y$10$YJUJ3Oflc11e1SFVVkC5heaGP.Q.KZ7NLHk1l05hYrPMbB/qrGbnS','en','active')
ON DUPLICATE KEY UPDATE name=VALUES(name),password_hash=VALUES(password_hash),language=VALUES(language),status='active';

INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='scorer'
WHERE u.email='scorer@pvct.local';

-- Scorers need match read/start/toss access plus the scoring write permission.
INSERT IGNORE INTO role_permissions (role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.permission_key IN ('fixtures.manage','scoring.write','reports.view')
WHERE r.slug='scorer';
