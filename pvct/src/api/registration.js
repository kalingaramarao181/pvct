import { api } from './client';
export const getRegistrationTournament = (tournamentId, key) => api(`/public/tournaments/${tournamentId}/registration/${key}`);
export const getRegistrationDraft = (tournamentId, draftKey) => api(`/public/tournaments/${tournamentId}/registration/draft/${draftKey}`);
export const saveRegistrationDraft = (tournamentId, draftKey, payload) => api(`/public/tournaments/${tournamentId}/registration/draft/${draftKey}`, { method: 'PUT', body: JSON.stringify(payload) });
export const submitRegistration = (tournamentId, key, payload) => api(`/public/tournaments/${tournamentId}/registration/${key}/submit`, { method: 'POST', body: JSON.stringify(payload) });
export const getPublicPlayer = playerCode => api(`/public/players/${playerCode}`);
