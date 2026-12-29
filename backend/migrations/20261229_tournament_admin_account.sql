-- Dedicated tournament administrator account for local PVCT development.
-- Login: tournament.admin@pvct.local
-- Password: PVCT@Admin2027

INSERT INTO users (name,email,phone,password_hash,language,status)
VALUES ('PVCT Tournament Admin','tournament.admin@pvct.local',NULL,'$2y$10$ZKK.5xM70eqUDTduk7UlCeNb3WL5swecNX8td0m8x/HdBJRH0m6DC','en','active')
ON DUPLICATE KEY UPDATE name=VALUES(name),password_hash=VALUES(password_hash),language=VALUES(language),status='active';

INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='tournament-admin'
WHERE u.email='tournament.admin@pvct.local';

UPDATE user_roles ur
JOIN users u ON u.id=ur.user_id
JOIN roles r ON r.id=ur.role_id
SET ur.tournament_id=(SELECT id FROM tournaments WHERE name='Palagara Village Crickt Tornament' ORDER BY id DESC LIMIT 1)
WHERE u.email='tournament.admin@pvct.local' AND r.slug='tournament-admin';

-- Tournament Admin can manage tournament operations, but not user identity or global permissions.
UPDATE pvct_resource_permissions rp
JOIN roles ro ON ro.id=rp.role_id
JOIN pvct_resources r ON r.id=rp.resource_id
SET rp.can_view=0,rp.can_create=0,rp.can_edit=0,rp.can_delete=0,rp.can_approve=0,rp.can_upload=0
WHERE ro.slug='tournament-admin' AND r.resource_key IN ('users','permissions','audit_logs');
