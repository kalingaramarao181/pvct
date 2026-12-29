import { createContext, useContext, useMemo } from 'react';
import { useAdminAuth } from '../hooks/useAdminAuth';
import { PermissionService } from './PermissionService';

const PermissionContext = createContext(null);
export function PermissionProvider({ children }) { const auth=useAdminAuth(); const value=useMemo(() => { const resources=auth.user?.resources || []; return { ...auth, authenticated: auth.isAuthenticated, profile: auth.user, resources, can: (resource, action = 'view') => PermissionService.can(auth.user, resource, action), isAdmin: PermissionService.can(auth.user, 'reports.view') }; }, [auth]); return <PermissionContext.Provider value={value}>{children}</PermissionContext.Provider>; }
export const usePermissions = () => useContext(PermissionContext);
