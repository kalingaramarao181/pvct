import { useEffect, useState } from 'react';
import { getCurrentUser, logout as logoutRequest, refresh } from '../api/auth';
import { clearToken, readRefreshToken, readToken, saveTokens } from '../utils/sessionStorage';

export function useAdminAuth() {
  const [token, setToken] = useState(readToken());
  const [user, setUser] = useState(null);
  const [checking, setChecking] = useState(Boolean(token));
  useEffect(() => { if (!token) return undefined; getCurrentUser(token).then(setUser).catch(async () => { const refreshToken=readRefreshToken(); if (!refreshToken) { clearToken(); setToken(null); return; } try { const result=await refresh(refreshToken); saveTokens(result.tokens, Boolean(localStorage.getItem('pvct_refresh_token'))); setToken(result.tokens.access_token); setUser(result.user); } catch (error) { clearToken(); setToken(null); } }).finally(() => setChecking(false)); return undefined; }, [token]);
  const signIn = (nextUser, nextToken) => { setUser(nextUser); setToken(nextToken); };
  const signOut = async () => { const activeToken=token; clearToken(); setUser(null); setToken(null); if (activeToken) await logoutRequest(activeToken).catch(() => {}); };
  return { token, user, checking, isAuthenticated: Boolean(token && user), signIn, signOut };
}
