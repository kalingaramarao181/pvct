import { useEffect, useState } from 'react';
import SessionEntry from '../auth/SessionEntry';
import Secure from '../components/Secure';
import AdminDashboard from '../pages/Dashboard/AdminDashboard';
import RoleDashboard from '../pages/RoleDashboard';
import { usePermissions } from '../auth/PermissionContext';
import { navigate } from './navigation';
import PublicRegistrationPage from '../pages/PublicRegistrationPage';
import PublicMatchPage from '../pages/PublicMatchPage';

function DashboardRoutes() { const { user, token, signOut }=usePermissions(); const role=user?.roles?.[0]?.slug; const logout=async()=>{await signOut();navigate('/');}; if(window.location.pathname==='/dashboard/profile')return <RoleDashboard user={user} onLogout={logout} />; if(['super-admin','super_admin','main-admin','tournament-admin','scorer','captain'].includes(role))return <AdminDashboard user={user} token={token} onLogout={logout} />; return <RoleDashboard user={user} onLogout={logout} />; }
export default function AppRoutes() { const [path,setPath]=useState(window.location.pathname); useEffect(() => { const update=()=>setPath(window.location.pathname); window.addEventListener('popstate',update); return()=>window.removeEventListener('popstate',update); }, []); const registration=path.match(/^\/register\/tournament\/(\d+)(?:\/([a-f0-9]{64}))?$/); const match=path.match(/^\/matches\/(\d+)$/); if(registration)return <PublicRegistrationPage tournamentId={registration[1]} publicKey={registration[2]} />; if(match)return <PublicMatchPage matchId={match[1]} onSignIn={()=>navigate('/login')} />; if(path.startsWith('/dashboard'))return <Secure><DashboardRoutes /></Secure>; return <SessionEntry />; }
