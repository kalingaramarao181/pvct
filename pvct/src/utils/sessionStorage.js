import { ACCESS_TOKEN_KEY, REFRESH_TOKEN_KEY } from '../config/appConfig';

export function readToken() { return localStorage.getItem(ACCESS_TOKEN_KEY) || sessionStorage.getItem(ACCESS_TOKEN_KEY); }
export function saveTokens(tokens, remember) { const store=remember ? localStorage : sessionStorage; store.setItem(ACCESS_TOKEN_KEY, tokens.access_token); store.setItem(REFRESH_TOKEN_KEY, tokens.refresh_token); }
export function readRefreshToken() { return localStorage.getItem(REFRESH_TOKEN_KEY) || sessionStorage.getItem(REFRESH_TOKEN_KEY); }
export function clearToken() { localStorage.removeItem(ACCESS_TOKEN_KEY); localStorage.removeItem(REFRESH_TOKEN_KEY); sessionStorage.removeItem(ACCESS_TOKEN_KEY); sessionStorage.removeItem(REFRESH_TOKEN_KEY); }
