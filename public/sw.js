/* Service Worker PKBM MESRA: menerima notifikasi push dan membukanya saat diklik. */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));

self.addEventListener('push', (event) => {
    let d = {};
    try { d = event.data ? event.data.json() : {}; } catch (e) { d = { body: event.data && event.data.text() }; }
    event.waitUntil(self.registration.showNotification(d.title || 'PKBM MESRA', {
        body: d.body || 'Ada pengumuman baru.',
        icon: d.icon || '/images/favicon.png',
        badge: '/images/favicon.png',
        tag: d.tag || 'pengumuman',
        renotify: true,
        data: { url: d.url || '/pengumuman' },
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = new URL(event.notification.data?.url || '/pengumuman', self.location.origin).href;
    event.waitUntil((async () => {
        const tabs = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const tab = tabs.find((t) => t.url.startsWith(self.location.origin));
        if (tab) { await tab.focus(); return tab.navigate(url); }
        return self.clients.openWindow(url);
    })());
});
