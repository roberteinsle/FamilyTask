import './passkeys';
import { forgetPushSubscription, initPush } from './push';
import { forgetLocalData, initTasks } from './tasks';

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}

initTasks();
initPush().catch(() => {});

// Sign-out: nothing of the family stays on the device, and it gets no more pushes.
document.querySelectorAll('form[data-logout]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        if (form.dataset.cleaned) {
            return;
        }
        event.preventDefault();
        const timeout = new Promise((resolve) => setTimeout(resolve, 1500));
        await Promise.race([Promise.all([forgetPushSubscription(), forgetLocalData()]), timeout]).catch(() => {});
        form.dataset.cleaned = '1';
        form.submit();
    });
});
