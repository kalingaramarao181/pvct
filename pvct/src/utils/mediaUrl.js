import { API_BASE } from '../config/appConfig';
const apiRoot=API_BASE.replace(/\/index\.php\/api\/v1\/?$/,'');
export const mediaUrl=path=>{if(!path)return'';if(/^https?:\/\//i.test(path))return path;const normalized=String(path).startsWith('/')?String(path):`/${path}`;const base=normalized.toLowerCase().startsWith('/pvct/')?apiRoot.replace(/\/pvct$/i,''):apiRoot;return `${base}${normalized}`;};
