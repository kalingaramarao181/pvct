import { api } from './client';
export const getPublicDashboard = () => api('/public/dashboard');
export const getPublicMatch = id => api(`/public/matches/${id}`);
