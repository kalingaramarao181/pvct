export function navigate(path) { const current=window.location.pathname.match(/^\/dashboard\/tournaments\/(\d+)$/); if(path==='/dashboard/matches'&&current)path=`/dashboard/matches?tournament_id=${current[1]}&create=1`; window.history.pushState({}, '', path); window.dispatchEvent(new PopStateEvent('popstate')); }
export function usePathname() { return window.location.pathname; }
