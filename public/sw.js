// FamilyTask service worker: keeps the task list usable offline.
// Pages: network first, the last home page as fallback. Built assets and
// icons: cache first (file names carry a hash). The API is never cached;
// offline changes wait in IndexedDB (resources/js/offline-queue.js).
const VERSION = 'v2';
const PAGES = `pages-${VERSION}`;
const STATIC = `static-${VERSION}`;

self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        for (const key of await caches.keys()) {
            if (key !== PAGES && key !== STATIC) {
                await caches.delete(key);
            }
        }
        await self.clients.claim();
    })());
});

self.addEventListener('message', (event) => {
    // Sent on sign-out: nothing of the family stays on the device.
    if (event.data === 'clear') {
        event.waitUntil(caches.delete(PAGES));
    }
    // Sent after changes reached the server: keep the offline copy current.
    if (event.data === 'refresh') {
        event.waitUntil(homePage(new Request('/', { credentials: 'same-origin' })).catch(() => {}));
    }
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        if (url.pathname === '/') {
            event.respondWith(homePage(request));
        }
        return;
    }

    if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/') || url.pathname === '/manifest.webmanifest' || url.pathname === '/favicon.svg') {
        event.respondWith(cacheFirst(request));
    }
});

async function homePage(request) {
    const cache = await caches.open(PAGES);
    try {
        const response = await fetch(request);
        if (response.ok && !response.redirected) {
            await cache.put('/', response.clone());
        } else if (response.redirected) {
            // Signed out or no family: forget the old page.
            await cache.delete('/');
        }
        return response;
    } catch (error) {
        const cached = await cache.match('/');
        if (cached) {
            return cached;
        }
        throw error;
    }
}

async function cacheFirst(request) {
    const cache = await caches.open(STATIC);
    const cached = await cache.match(request);
    if (cached) {
        return cached;
    }
    const response = await fetch(request);
    if (response.ok) {
        await cache.put(request, response.clone());
    }
    return response;
}

// Web Push: the server sends {title, body, url, tag} (App\Services\Push\PushMessage).
self.addEventListener('push', (event) => {
    let data = {};
    try {
        data = event.data ? event.data.json() : {};
    } catch {
        data = { body: event.data?.text() };
    }
    event.waitUntil(self.registration.showNotification(data.title || 'FamilyTask', {
        body: data.body || '',
        tag: data.tag || undefined,
        icon: '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        data: { url: data.url || '/' },
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const target = new URL(event.notification.data?.url || '/', self.location.origin);
    if (target.origin !== self.location.origin) {
        return; // Only ever open the app itself.
    }
    event.waitUntil((async () => {
        for (const client of await self.clients.matchAll({ type: 'window', includeUncontrolled: true })) {
            if (new URL(client.url).origin === target.origin) {
                await client.focus();
                return client.navigate(target.href);
            }
        }
        return self.clients.openWindow(target.href);
    })());
});
