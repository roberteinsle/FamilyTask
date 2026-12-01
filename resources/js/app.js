import './passkeys';
import { initLogout, initTasks } from './tasks';

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}

initTasks();
initLogout();
