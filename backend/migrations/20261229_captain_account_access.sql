-- Dedicated team captain account for local PVCT development.
-- Login: captain@pvct.local
-- Password: PVCT@Captain2027

INSERT INTO users (name,email,phone,password_hash,language,status)
VALUES ('PVCT Team Captain','captain@pvct.local',NULL,'$2y$10$gd0bkfJh3.2l2Cxlf892MecvA3amcFIO6emjzs7Ve3Q8p8ZJMsBZy','en','active')
ON DUPLICATE KEY UPDATE name=VALUES(name),password_hash=VALUES(password_hash),language=VALUES(language),status='active';

INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='captain'
WHERE u.email='captain@pvct.local';

-- Captain workspace: team/player roster, registrations, fixture visibility and profile.
INSERT IGNORE INTO role_permissions (role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.permission_key IN ('tournaments.manage','fixtures.manage','reports.view')
WHERE r.slug='captain';
