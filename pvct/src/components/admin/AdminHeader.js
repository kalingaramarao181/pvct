import Icon from '../Icon';
import PVCTLogo from '../PVCTLogo';
import { navigate } from '../../routes/navigation';

export default function AdminHeader({ active, user }) { return <header className="admin-header"><div className="mobile-admin-logo"><PVCTLogo compact /></div><div className="breadcrumb"><span>PVCT Admin</span><b>/</b><strong>{active}</strong></div><div className="admin-header-actions"><button className="icon-button" aria-label="Search"><Icon name="search" /></button><button className="notification-button" aria-label="Notifications"><Icon name="bell" /><i /></button><button className="header-profile-button" aria-label="Open my profile" title="My profile" onClick={()=>navigate('/dashboard/profile')}><span className="header-avatar">{user?.name?.slice(0, 2).toUpperCase() || 'AD'}</span><span className="header-profile-name">{user?.name||'My profile'}</span><span className="header-profile-chevron">⌄</span></button></div></header>; }
