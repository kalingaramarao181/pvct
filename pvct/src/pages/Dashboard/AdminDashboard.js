import { useEffect, useState } from 'react';
import { getAdminOverview } from '../../api/dashboard';
import { navigate } from '../../routes/navigation';
import AdminHeader from '../../components/admin/AdminHeader';
import AdminSidebar from '../../components/admin/AdminSidebar';
import DashboardCards from '../../components/admin/DashboardCards';
import AdminResourcePage from './AdminResourcePage';
import TournamentDetailPage from './TournamentDetailPage';
import TeamDetailPage from './TeamDetailPage';
import PlayerDetailPage from './PlayerDetailPage';
import MatchDetailPage from './MatchDetailPage';
import OverviewWorkspace from '../../components/admin/OverviewWorkspace';

const paths={Overview:'/dashboard','Access management':'/dashboard/access-management','Users & roles':'/dashboard/access-management',Tournaments:'/dashboard/tournaments','Teams & players':'/dashboard/teams','Fixtures & matches':'/dashboard/matches','Live scoring':'/dashboard/scoring',Permissions:'/dashboard/permissions','System settings':'/dashboard/settings'};
const activeFromPath=pathname=>Object.keys(paths).find(label=>paths[label]===pathname)||'Overview';

export default function AdminDashboard({user,token,onLogout}){
 const[active,setActive]=useState(()=>activeFromPath(window.location.pathname)),[overview,setOverview]=useState(null),[loading,setLoading]=useState(true),[notice,setNotice]=useState('');
 useEffect(()=>{getAdminOverview(token).then(setOverview).catch(error=>setNotice(error.message)).finally(()=>setLoading(false));},[token]);
 const firstName=user?.name?.split(' ')[0]||'Admin';
 const loaders={'Users & roles':()=>import('../../api/admin').then(m=>m.getAdminUsers(token)),'Access management':()=>import('../../api/admin').then(m=>m.getAdminUsers(token)),Tournaments:()=>import('../../api/admin').then(m=>m.getAdminTournaments(token)),'Teams & players':()=>import('../../api/admin').then(m=>m.getAdminTeams(token)),'Fixtures & matches':()=>import('../../api/admin').then(m=>m.getAdminMatches(token)),'Live scoring':()=>import('../../api/admin').then(m=>m.getAdminMatches(token))};
 const selectResource=label=>{const next=label==='Users & roles'?'Access management':label;setActive(next);navigate(paths[next]||'/dashboard');};
 if(/^\/dashboard\/tournaments\/\d+$/.test(window.location.pathname))return <TournamentDetailPage user={user} token={token} onLogout={onLogout} tournamentId={window.location.pathname.split('/').pop()}/>;
 if(/^\/dashboard\/teams\/\d+$/.test(window.location.pathname))return <TeamDetailPage user={user} token={token} onLogout={onLogout} teamId={window.location.pathname.split('/').pop()}/>;
 if(/^\/dashboard\/players\/\d{6}$/.test(window.location.pathname))return <PlayerDetailPage user={user} onLogout={onLogout} playerCode={window.location.pathname.split('/').pop()}/>;
 if(/^\/dashboard\/matches\/\d+$/.test(window.location.pathname))return <MatchDetailPage user={user} token={token} onLogout={onLogout} matchId={window.location.pathname.split('/').pop()}/>;
 return <div className="admin-shell"><AdminSidebar user={user} active={active} onNavigate={selectResource} onLogout={onLogout}/><main className="admin-main"><AdminHeader active={active} user={user}/><div className="admin-content">{active!=='Overview'?<AdminResourcePage active={active} token={token} loaders={loaders}/>:<><div className="welcome-row"><div><p className="eyebrow">PVCT 2027 SEASON</p><h1>Good morning, {firstName} <span>✦</span></h1><p className="welcome-copy">Here’s what is happening across your tournament ecosystem today.</p></div><button className="create-button" onClick={()=>selectResource('Tournaments')}>+ Create tournament</button></div>{notice&&<div className="admin-notice">{notice}<button onClick={()=>setNotice('')}>x</button></div>}<DashboardCards stats={overview?.stats||{}} loading={loading}/><OverviewWorkspace overview={overview} onSelect={selectResource}/></>}</div></main></div>;
}
