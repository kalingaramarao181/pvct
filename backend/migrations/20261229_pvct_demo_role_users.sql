-- PVCT local role demonstration accounts.
-- Run after the existing roles have been seeded. Passwords are for local development only.

INSERT IGNORE INTO users (name,email,phone,password_hash,language,status) VALUES
('PVCT Tournament Admin','tournament.admin@pvct.local',NULL,'$2y$10$Z95XiDPWuoLMaq6RS1NMjuzyjKJafo6r3xv5sOyHGNYhZqnHTK.vC','en','active'),
('PVCT Match Scorer','scorer@pvct.local',NULL,'$2y$10$vIeXorxivN8dOrPjFIqMIeqtgj8rebcX0J3G4rgForUfbgRQGzdDS','en','active'),
('PVCT Team Captain','captain@pvct.local',NULL,'$2y$10$Ktr5cZLFE8z0UYRdj.kfLu8rPr8uqb5AptA5ZhVz5uN4aotWSI2iC','en','active'),
('PVCT Player','player@pvct.local',NULL,'$2y$10$Joqd9s63iI6MPf2vy2sImellglPhyTOIDxTJTwg4kP.9J7QqI//2.','en','active'),
('PVCT Public Viewer','viewer@pvct.local',NULL,'$2y$10$D2GbNRLc0RvsJOfPXgJKgeKtd8uQA4EYDthcIXyqBuQpRYnBORefi','en','active');

INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='tournament-admin' WHERE u.email='tournament.admin@pvct.local';
INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='scorer' WHERE u.email='scorer@pvct.local';
INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='captain' WHERE u.email='captain@pvct.local';
INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='player' WHERE u.email='player@pvct.local';
INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id)
SELECT u.id,r.id,NULL FROM users u JOIN roles r ON r.slug='public-viewer' WHERE u.email='viewer@pvct.local';
