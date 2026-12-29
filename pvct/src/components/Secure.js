import { usePermissions } from '../auth/PermissionContext';
export default function Secure({ children }) { const { checking, authenticated }=usePermissions(); if(checking)return <div className="app-loading"><span className="button-spinner" /> Checking secure session…</div>; return authenticated ? children : null; }
