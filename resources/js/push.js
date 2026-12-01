import { api } from './api';

// "Turn on notifications" card on the home page. Push needs a service
// worker and the Push API; on iPhone/iPad only in the installed app
// (home screen), so Safari in a tab gets a hint instead of the button.

function publicKey() {
    return document.querySelector('meta[name="vapid-public-key"]')?.content || '';
}

function supported() {
    return 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
}

function isAppleMobile() {
    return /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
}

function isInstalled() {
    return window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
}

function keyToBytes(base64url) {
    const padded = (base64url + '='.repeat((4 - (base64url.length % 4)) % 4)).replace(/-/g, '+').replace(/_/g, '/');
    return Uint8Array.from(atob(padded), (c) => c.charCodeAt(0));
}

async function currentSubscription() {
    const registration = await navigator.serviceWorker.ready;
    return registration.pushManager.getSubscription();
}

function show(card, state) {
    card.hidden = false;
    card.querySelectorAll('[data-push-state]').forEach((el) => {
        el.hidden = el.dataset.pushState !== state;
    });
}

async function subscribe(card) {
    const permission = await Notification.requestPermission();
    if (permission !== 'granted') {
        show(card, permission === 'denied' ? 'denied' : 'off');
        return;
    }
    const registration = await navigator.serviceWorker.ready;
    const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: keyToBytes(publicKey()),
    });
    const response = await api('POST', '/api/push-subscriptions', { ...subscription.toJSON(), content_encoding: 'aes128gcm' });
    show(card, response.ok ? 'on' : 'error');
}

async function unsubscribe(card) {
    const subscription = await currentSubscription();
    if (subscription) {
        await api('DELETE', '/api/push-subscriptions', { endpoint: subscription.endpoint });
        await subscription.unsubscribe();
    }
    show(card, 'off');
}

export async function initPush() {
    const card = document.getElementById('push-card');
    if (!card || !publicKey()) {
        return;
    }

    if (!supported()) {
        if (isAppleMobile() && !isInstalled()) {
            show(card, 'install');
        }
        return;
    }

    if (Notification.permission === 'denied') {
        show(card, 'denied');
        return;
    }

    const subscription = await currentSubscription();
    if (subscription && Notification.permission === 'granted') {
        // Keep the server's copy current (keys can rotate, or the account changed).
        api('POST', '/api/push-subscriptions', { ...subscription.toJSON(), content_encoding: 'aes128gcm' }).catch(() => {});
        return; // Already on: the card stays out of the way.
    }
    show(card, 'off');

    card.querySelector('[data-push-action="on"]')?.addEventListener('click', () => subscribe(card).catch(() => show(card, 'error')));
    card.querySelector('[data-push-action="off"]')?.addEventListener('click', () => unsubscribe(card).catch(() => show(card, 'error')));
}

/** Sign-out: this browser stops getting the account's notifications. */
export async function forgetPushSubscription() {
    if (!supported()) {
        return;
    }
    const registration = await navigator.serviceWorker.getRegistration();
    const subscription = await registration?.pushManager.getSubscription();
    if (subscription) {
        await api('DELETE', '/api/push-subscriptions', { endpoint: subscription.endpoint }, { keepalive: true }).catch(() => {});
        await subscription.unsubscribe().catch(() => {});
    }
}
