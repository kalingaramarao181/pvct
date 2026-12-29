import PVCTLogo from '../components/PVCTLogo';
import Icon from '../components/Icon';
import LoginForm from '../forms/LoginForm';

export default function LoginPage({ onSuccess, onClose }) {
  return <div className="login-drawer-layer" role="dialog" aria-modal="true" aria-label="PVCT sign in"><button className="drawer-scrim" onClick={onClose} aria-label="Close sign in" /><aside className="login-drawer"><div className="drawer-head"><PVCTLogo compact /><button className="drawer-close" onClick={onClose} aria-label="Close">×</button></div><div className="drawer-body"><span className="eyebrow">SECURE SIGN IN</span><h2>Welcome back</h2><p className="login-subtitle">Sign in and we’ll take you directly to the workspace built for your PVCT role.</p><div className="login-role-preview"><span>Main Admin</span><span>Tournament Admin</span><span>Scorer</span><span>Captain</span><span>Player</span></div><LoginForm onSuccess={onSuccess} /><p className="login-help">Your role and access are verified from the PVCT database.</p></div><div className="drawer-footer"><span className="secure-label"><Icon name="lock" size={13} /> Protected by PVCT</span><span>Need access? Contact the platform owner.</span></div></aside></div>;
}
