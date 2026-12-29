import { api } from './client';

export const login = (email, password) => api('/auth/login', { method: 'POST', body: JSON.stringify({ email, password }) });
export const refresh = refreshToken => api('/auth/refresh', { method: 'POST', body: JSON.stringify({ refresh_token: refreshToken }) });
export const getCurrentUser = token => api('/auth/me', { token });
export const logout = token => api('/auth/logout', { method: 'POST', token });
