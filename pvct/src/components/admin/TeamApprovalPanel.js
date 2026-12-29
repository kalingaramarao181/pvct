import { useCallback, useEffect, useState } from 'react';
import { approveTeam, getAdminTeams } from '../../api/admin';

export default function TeamApprovalPanel({ token }) {
  const tournamentId = new URLSearchParams(window.location.search).get('tournament_id');
  const [rows, setRows] = useState([]);
  const [notice, setNotice] = useState('');
  const load = useCallback(() => {
    if (tournamentId) getAdminTeams(token, tournamentId).then(setRows).catch(() => {});
  }, [token, tournamentId]);
  useEffect(() => { load(); }, [load]);
  const approve = row => approveTeam(token, row.id).then(() => { setNotice(`${row.team_name} accepted.`); load(); });
  if (!tournamentId) return null;
  const pending = rows.filter(row => row.registration_status === 'draft');
  return <section className="approval-panel"><div><span className="eyebrow">ADMIN REVIEW</span><h3>Team applications</h3><p>Review captains before accepting a team into this tournament.</p></div>{notice && <span className="share-notice">{notice}</span>}{pending.length === 0 ? <div className="approval-empty">No pending team applications.</div> : <div className="approval-list">{pending.map(row => <div className="approval-row" key={row.id}><div><strong>{row.team_name}</strong><small>{row.village} · Captain: {row.captain_name || 'Not assigned'} · {row.player_count || 0} players</small></div><button className="create-button compact-button" onClick={() => approve(row)}>Accept team</button></div>)}</div>}</section>;
}
