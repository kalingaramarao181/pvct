import { api } from './client';

export const getResources = token => api('/admin/resources', { token });
export const createResource = (token, payload) => api('/admin/resources', { method: 'POST', token, body: JSON.stringify(payload) });
export const updateResource = (token, id, payload) => api(`/admin/resources/${id}`, { method: 'PUT', token, body: JSON.stringify(payload) });
export const archiveResource = (token, id) => api(`/admin/resources/${id}`, { method: 'DELETE', token });
export const getResourcePermissions = (token, id) => api(`/admin/resources/${id}/permissions`, { token });
export const saveResourcePermissions = (token, id, rows) => api(`/admin/resources/${id}/permissions`, { method: 'PUT', token, body: JSON.stringify(rows) });
export const getUserPermissionOverrides = (token, userId) => api(`/admin/users/${userId}/permissions`, { token });
export const saveUserPermissionOverrides = (token, userId, rows) => api(`/admin/users/${userId}/permissions`, { method: 'PUT', token, body: JSON.stringify(rows) });
