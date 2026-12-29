// Vercel/custom HTTPS deployments use the same-origin /api proxy; local development talks to PHP directly.
const browserHost = typeof window !== 'undefined' ? window.location.hostname : '';
const localClient = browserHost === 'localhost' || browserHost === '127.0.0.1' || browserHost === '';
export const API_BASE = process.env.REACT_APP_API_BASE_URL || (localClient ? 'http://pvct.beedatatech.com/index.php/api/v1' : '/api');
export const ACCESS_TOKEN_KEY = 'pvct_access_token';
export const REFRESH_TOKEN_KEY = 'pvct_refresh_token';
export const ADMIN_ROLES = ['super_admin', 'super-admin', 'main-admin'];
