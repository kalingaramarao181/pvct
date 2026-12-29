import { api } from './client';

export const getAdminOverview = token => api('/admin/overview', { token });
