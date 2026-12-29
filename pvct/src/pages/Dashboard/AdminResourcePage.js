import { useCallback, useEffect, useState } from 'react';
import ResourceTable from '../../components/admin/ResourceTable';
import ResourceCatalog from '../../components/admin/ResourceCatalog';
import AccessManagement from '../../components/admin/AccessManagement';
import TeamManager from '../../components/admin/TeamManager';
import TeamApprovalPanel from '../../components/admin/TeamApprovalPanel';
import TeamMediaPanel from '../../components/admin/TeamMediaPanel';
import TournamentWorkspace from '../../components/admin/TournamentWorkspace';
import MatchManager from '../../components/admin/MatchManager';
import { getAdminTournaments } from '../../api/admin';

const definitions = {
  'Users & roles': { eyebrow: 'IDENTITY & ACCESS', title: 'Users and roles', columns: [{ key: 'name', label: 'Name' }, { key: 'email', label: 'Email' }, { key: 'status', label: 'Status' }, { key: 'created_at', label: 'Created' }] },
  Tournaments: { eyebrow: 'COMPETITIONS', title: 'Tournaments and seasons', columns: [{ key: 'name', label: 'Tournament' }, { key: 'season_name', label: 'Season' }, { key: 'year', label: 'Year' }, { key: 'status', label: 'Status' }] },
  'Teams & players': { eyebrow: 'TEAM OPERATIONS', title: 'Teams and players', columns: [{ key: 'team_name', label: 'Team' }, { key: 'village', label: 'Village' }, { key: 'owner_name', label: 'Owner' }, { key: 'player_count', label: 'Players' }] },
  'Fixtures & matches': { eyebrow: 'MATCH CENTRE', title: 'Fixtures and matches', columns: [{ key: 'team_a_name', label: 'Team A' }, { key: 'team_b_name', label: 'Team B' }, { key: 'scheduled_at', label: 'Scheduled' }, { key: 'status', label: 'Status' }] },
  'Live scoring': { eyebrow: 'SCORING OPERATIONS', title: 'Scoring matches', columns: [{ key: 'team_a_name', label: 'Team A' }, { key: 'team_b_name', label: 'Team B' }, { key: 'status', label: 'State' }, { key: 'version', label: 'Version' }] },
  Permissions: { eyebrow: 'ACCESS CONTROL', title: 'Permission policy', columns: [{ key: 'permission_key', label: 'Permission' }, { key: 'scope', label: 'Scope' }] },
  'System settings': { eyebrow: 'PLATFORM', title: 'System settings', columns: [{ key: 'setting_key', label: 'Setting' }, { key: 'setting_value', label: 'Value' }] }
};

function MatchTournamentFilter({ token, value, onChange }) {
  const [tournaments, setTournaments] = useState([]);
  useEffect(() => {
    getAdminTournaments(token).then(result => setTournaments(Array.isArray(result) ? result : [])).catch(() => setTournaments([]));
  }, [token]);
  return <div className="match-filter-bar"><label><span>Tournament</span><select value={value} onChange={event => onChange(event.target.value)}><option value="">All tournaments</option>{tournaments.map(item => <option key={item.id} value={item.id}>{item.name}</option>)}</select></label><small>{value ? 'Showing fixtures for the selected tournament' : 'Showing fixtures from every tournament'}</small></div>;
}

export default function AdminResourcePage({ active, token, loaders }) {
  const definition = definitions[active] || definitions.Tournaments;
  const loader = useCallback(() => loaders[active] ? loaders[active]() : Promise.resolve([]), [active, loaders]);
  const [tournamentId, setTournamentId] = useState(new URLSearchParams(window.location.search).get('tournament_id') || '');
  const updateTournament = value => {
    setTournamentId(value);
    const path = value ? `/dashboard/matches?tournament_id=${value}` : '/dashboard/matches';
    window.history.replaceState({}, '', path);
  };
  if (active === 'Access management' || active === 'Users & roles') return <AccessManagement token={token} />;
  if (active === 'Permissions') return <ResourceCatalog token={token} />;
  if (active === 'Tournaments') return <TournamentWorkspace token={token} />;
  if (active === 'Teams & players') return <><TeamApprovalPanel token={token} /><TeamMediaPanel token={token} /><TeamManager token={token} /></>;
  if (active === 'Fixtures & matches') return <><MatchTournamentFilter token={token} value={tournamentId} onChange={updateTournament} /><MatchManager key={tournamentId || 'all'} token={token} tournamentId={tournamentId} /></>;
  return <ResourceTable eyebrow={definition.eyebrow} title={definition.title} columns={definition.columns} loader={loader} />;
}
