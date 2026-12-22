/* CookMate service worker
 * - Static assets (CSS/JS/images/fonts): stale-while-revalidate
 * - Cooking Mode recipe pages: network first, last copy kept so you can cook offline
 * - Accounts, APIs and personal pages are NEVER cached (safe on shared computers). */
const CACHE = 'cookmate-pwa-v2';
const OFFLINE_URL = new URL('offline.html', self.registration.scope).href;

self.addEventListener('install', e => {
  e.waitUntil(caches.open(CACHE).then(c => c.add(OFFLINE_URL)).catch(() => {}).then(() => self.skipWaiting()));
});
self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  const sameOrigin = url.origin === self.location.origin;
  const isCdn = /cdn\.jsdelivr\.net|fonts\.googleapis\.com|fonts\.gstatic\.com/.test(url.host);
  if (sameOrigin && url.pathname.includes('/api/')) return;

  if (req.mode === 'navigate') {
    if (sameOrigin && url.pathname.endsWith('/pages/cooking-mode.php') && url.searchParams.get('id')) {
      e.respondWith(fetch(req).then(res => { if (res.ok) { const copy = res.clone(); caches.open(CACHE).then(c => c.put(req, copy)); } return res; })
        .catch(() => caches.match(req).then(r => r || caches.match(OFFLINE_URL))));
    } else if (sameOrigin) {
      e.respondWith(fetch(req).catch(() => caches.match(OFFLINE_URL)));
    }
    return;
  }
  if ((sameOrigin && url.pathname.includes('/assets/')) || isCdn) {
    e.respondWith(caches.open(CACHE).then(async c => {
      const cached = await c.match(req);
      const net = fetch(req).then(res => { if (res.ok || res.type === 'opaque') c.put(req, res.clone()); return res; }).catch(() => cached);
      return cached || net;
    }));
  }
});
