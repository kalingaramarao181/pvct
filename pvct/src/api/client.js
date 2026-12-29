import { API_BASE } from '../config/appConfig';

export async function api(path, options = {}) {
  const { token, ...requestOptions } = options;
  const mobileApp = typeof window !== 'undefined' && window.location.protocol === 'file:';
  const response = await fetch(`${API_BASE}${path}`, {
    ...requestOptions,
    headers: {
      Accept: 'application/json',
      ...(requestOptions.body && !(requestOptions.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}),
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(mobileApp ? { 'X-PVCT-Mobile': '1' } : {}),
      ...(requestOptions.headers || {}),
    },
  });
  const payload = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(payload?.error?.message || 'Request failed');
  return payload.data;
}
