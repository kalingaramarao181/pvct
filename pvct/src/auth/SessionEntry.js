import { useEffect, useState } from 'react';
import HomePage from '../pages/HomePage';
import LoginPage from './LoginPage';
import { usePermissions } from './PermissionContext';
import { navigate } from '../routes/navigation';

export default function SessionEntry() { const { authenticated, signIn }=usePermissions(); const [loginOpen,setLoginOpen]=useState(window.location.pathname==='/login'); useEffect(() => { if(authenticated&&window.location.pathname!=='/dashboard')navigate('/dashboard'); }, [authenticated]); if(authenticated)return null; return <><HomePage onSignIn={() => setLoginOpen(true)} />{loginOpen&&<LoginPage onClose={() => setLoginOpen(false)} onSuccess={(user,token)=>{setLoginOpen(false);signIn(user,token);navigate('/dashboard');}} />}</>; }
