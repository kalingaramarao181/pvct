// Keep the override for deployments, while the local client now uses the hosted PVCT API.
export const API_BASE = process.env.REACT_APP_API_BASE_URL || 'https://pvct.beedatatech.com/index.php/api/v1';
export const ACCESS_TOKEN_KEY = 'pvct_access_token';
export const REFRESH_TOKEN_KEY = 'pvct_refresh_token';
export const ADMIN_ROLES = ['super_admin', 'super-admin', 'main-admin'];
