-- PVCT resource catalog and permission matrix.
-- Additive only. Run against a backup/disposable copy first.

CREATE TABLE IF NOT EXISTS pvct_resources (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  resource_key VARCHAR(100) NOT NULL,
  display_name_en VARCHAR(150) NOT NULL,
  display_name_te VARCHAR(150) NOT NULL DEFAULT '',
  icon VARCHAR(80) NULL,
  route VARCHAR(180) NULL,
  component_key VARCHAR(100) NULL,
  resource_type VARCHAR(30) NOT NULL DEFAULT 'PAGE',
  parent_id BIGINT UNSIGNED NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_pvct_resource_key (resource_key),
  KEY idx_pvct_resource_parent (parent_id), KEY idx_pvct_resource_status (status),
  CONSTRAINT fk_pvct_resource_parent FOREIGN KEY (parent_id) REFERENCES pvct_resources(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pvct_resource_permissions (
  resource_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  can_view TINYINT(1) NOT NULL DEFAULT 0, can_create TINYINT(1) NOT NULL DEFAULT 0,
  can_edit TINYINT(1) NOT NULL DEFAULT 0, can_delete TINYINT(1) NOT NULL DEFAULT 0,
  can_export TINYINT(1) NOT NULL DEFAULT 0, can_import TINYINT(1) NOT NULL DEFAULT 0,
  can_upload TINYINT(1) NOT NULL DEFAULT 0, can_download TINYINT(1) NOT NULL DEFAULT 0,
  can_approve TINYINT(1) NOT NULL DEFAULT 0, can_reject TINYINT(1) NOT NULL DEFAULT 0,
  can_assign TINYINT(1) NOT NULL DEFAULT 0, can_manage TINYINT(1) NOT NULL DEFAULT 0,
  can_print TINYINT(1) NOT NULL DEFAULT 0, can_share TINYINT(1) NOT NULL DEFAULT 0,
  data_scope VARCHAR(20) NOT NULL DEFAULT 'OWN',
  updated_by BIGINT UNSIGNED NULL, updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (resource_id,role_id),
  CONSTRAINT fk_pvct_rp_resource FOREIGN KEY (resource_id) REFERENCES pvct_resources(id) ON DELETE CASCADE,
  CONSTRAINT fk_pvct_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_pvct_rp_user FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pvct_user_permission_overrides (
  user_id BIGINT UNSIGNED NOT NULL, resource_id BIGINT UNSIGNED NOT NULL,
  can_view TINYINT(1) NULL, can_create TINYINT(1) NULL, can_edit TINYINT(1) NULL, can_delete TINYINT(1) NULL,
  can_export TINYINT(1) NULL, can_import TINYINT(1) NULL, can_upload TINYINT(1) NULL, can_download TINYINT(1) NULL,
  can_approve TINYINT(1) NULL, can_reject TINYINT(1) NULL, can_assign TINYINT(1) NULL, can_manage TINYINT(1) NULL,
  can_print TINYINT(1) NULL, can_share TINYINT(1) NULL, data_scope VARCHAR(20) NULL,
  reason VARCHAR(500) NULL, updated_by BIGINT UNSIGNED NULL, updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id,resource_id),
  CONSTRAINT fk_pvct_upo_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pvct_upo_resource FOREIGN KEY (resource_id) REFERENCES pvct_resources(id) ON DELETE CASCADE,
  CONSTRAINT fk_pvct_upo_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO pvct_resources (resource_key,display_name_en,display_name_te,icon,route,component_key,resource_type,sort_order) VALUES
('dashboard','Overview','డాష్‌బోర్డ్','grid','/dashboard','dashboard','PAGE',10),
('users','Users & roles','వినియోగదారులు మరియు పాత్రలు','users','/dashboard/users','users','PAGE',20),
('permissions','Permissions','అనుమతులు','shield','/dashboard/permissions','permissions','PAGE',30),
('tournaments','Tournaments','టోర్నమెంట్లు','trophy','/dashboard/tournaments','tournaments','PAGE',40),
('seasons','Seasons & rules','సీజన్లు మరియు నియమాలు','calendar','/dashboard/seasons','seasons','PAGE',50),
('venues','Venues','మైదానాలు','map','/dashboard/venues','venues','PAGE',60),
('teams','Teams & players','జట్లు మరియు ఆటగాళ్లు','users','/dashboard/teams','teams','PAGE',70),
('registrations','Registrations','నమోదులు','clipboard','/dashboard/registrations','registrations','PAGE',80),
('payments','Offline payments','ఆఫ్‌లైన్ చెల్లింపులు','banknote','/dashboard/payments','payments','PAGE',90),
('fixtures','Fixtures & matches','మ్యాచ్ షెడ్యూల్','calendar','/dashboard/matches','fixtures','PAGE',100),
('live_scoring','Live scoring','లైవ్ స్కోరింగ్','activity','/dashboard/scoring','scoring','PAGE',110),
('results','Results approval','ఫలితాల ఆమోదం','check','/dashboard/results','results','PAGE',120),
('points_table','Points table','పాయింట్ల పట్టిక','table','/dashboard/points','points_table','PAGE',130),
('announcements','Announcements','ప్రకటనలు','bell','/dashboard/announcements','announcements','PAGE',140),
('gallery','Gallery','గ్యాలరీ','image','/dashboard/gallery','gallery','PAGE',150),
('awards','Awards','అవార్డులు','award','/dashboard/awards','awards','PAGE',160),
('reports','Reports','రిపోర్టులు','chart','/dashboard/reports','reports','PAGE',170),
('audit_logs','Audit logs','ఆడిట్ లాగ్స్','history','/dashboard/audit','audit_logs','PAGE',180),
('public_matches','Public matches','పబ్లిక్ మ్యాచ్‌లు','globe','/matches','public_matches','PUBLIC',200),
('public_scorecards','Public scorecards','పబ్లిక్ స్కోర్‌కార్డులు','score','/scorecards','public_scorecards','PUBLIC',210),
('profile','My profile','నా ప్రొఫైల్','user','/dashboard/profile','profile','PAGE',220);

-- Super admin receives every action. Other role defaults are intentionally narrow.
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_create,can_edit,can_delete,can_export,can_import,can_upload,can_download,can_approve,can_reject,can_assign,can_manage,can_print,can_share,data_scope)
SELECT r.id,ro.id,1,1,1,1,1,1,1,1,1,1,1,1,1,1,'ALL' FROM pvct_resources r JOIN roles ro ON ro.slug IN ('super-admin','super_admin');
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_create,can_edit,can_delete,can_export,can_upload,can_download,can_approve,can_reject,can_assign,can_manage,data_scope)
SELECT r.id,ro.id,1,IF(r.resource_key IN ('tournaments','seasons','venues','teams','fixtures','announcements','gallery','awards'),1,0),IF(r.resource_key IN ('tournaments','seasons','venues','teams','fixtures','announcements','gallery','awards'),1,0),0,1,1,1,IF(r.resource_key IN ('registrations','payments','results'),1,0),IF(r.resource_key IN ('registrations','payments'),1,0),IF(r.resource_key IN ('fixtures','live_scoring'),1,0),1,'TOURNAMENT' FROM pvct_resources r JOIN roles ro ON ro.slug='tournament-admin';
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_create,can_edit,can_upload,can_download,can_manage,data_scope)
SELECT r.id,ro.id,IF(r.resource_key IN ('dashboard','fixtures','live_scoring','public_matches','public_scorecards','profile'),1,0),IF(r.resource_key='live_scoring',1,0),IF(r.resource_key='live_scoring',1,0),IF(r.resource_key='live_scoring',1,0),1,IF(r.resource_key='live_scoring',1,0),'ASSIGNED' FROM pvct_resources r JOIN roles ro ON ro.slug='scorer';
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_create,can_edit,can_upload,can_download,data_scope)
SELECT r.id,ro.id,IF(r.resource_key IN ('dashboard','teams','registrations','fixtures','public_matches','public_scorecards','profile'),1,0),IF(r.resource_key IN ('registrations','teams'),1,0),IF(r.resource_key IN ('teams','registrations'),1,0),IF(r.resource_key='teams',1,0),1,'TEAM' FROM pvct_resources r JOIN roles ro ON ro.slug='captain';
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_edit,can_upload,data_scope)
SELECT r.id,ro.id,IF(r.resource_key IN ('dashboard','public_matches','public_scorecards','profile'),1,0),IF(r.resource_key='profile',1,0),IF(r.resource_key='profile',1,0),'OWN' FROM pvct_resources r JOIN roles ro ON ro.slug='player';
INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,data_scope)
SELECT r.id,ro.id,1,'PUBLIC' FROM pvct_resources r JOIN roles ro ON ro.slug='public-viewer' WHERE r.resource_type='PUBLIC';
