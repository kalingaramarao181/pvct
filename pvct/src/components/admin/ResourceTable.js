import { useEffect, useState } from 'react';

export default function ResourceTable({ title, eyebrow, loader, columns, empty = 'No records found.' }) {
  const [rows, setRows] = useState([]); const [loading, setLoading] = useState(true); const [error, setError] = useState('');
  useEffect(() => { let mounted = true; loader().then(data => mounted && setRows(Array.isArray(data) ? data : [])).catch(e => mounted && setError(e.message)).finally(() => mounted && setLoading(false)); return () => { mounted = false; }; }, [loader]);
  return <section className="resource-panel"><div className="panel-heading"><div><span className="eyebrow">{eyebrow}</span><h2>{title}</h2></div><span className="resource-count">{loading ? 'Loading…' : `${rows.length} records`}</span></div>{error && <div className="form-error">{error}</div>}{!loading && !error && rows.length === 0 && <div className="resource-empty">{empty}</div>}{!loading && !error && rows.length > 0 && <div className="resource-table-wrap"><table className="resource-table"><thead><tr>{columns.map(column => <th key={column.key}>{column.label}</th>)}</tr></thead><tbody>{rows.map((row, index) => <tr key={row.id || index}>{columns.map(column => <td key={column.key}>{column.render ? column.render(row) : row[column.key] ?? '—'}</td>)}</tr>)}</tbody></table></div>}</section>;
}
