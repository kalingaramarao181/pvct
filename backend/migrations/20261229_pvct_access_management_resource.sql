-- Add Access Management as a first-class PVCT resource.
-- Run after 20261228_pvct_resource_access_catalog.sql.

INSERT IGNORE INTO pvct_resources (resource_key,display_name_en,display_name_te,icon,route,component_key,resource_type,sort_order,status)
VALUES ('access_management','Access management','Access management','shield','/dashboard/access-management','AccessManagement','PAGE',25,'active');

INSERT IGNORE INTO pvct_resource_permissions (resource_id,role_id,can_view,can_create,can_edit,can_delete,can_manage,can_assign,data_scope)
SELECT r.id,ro.id,1,1,1,1,1,1,'ALL'
FROM pvct_resources r JOIN roles ro ON ro.slug IN ('super-admin','super_admin','main-admin')
WHERE r.resource_key='access_management';
