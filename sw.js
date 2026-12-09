const CACHE_NAME = 'nv-pocket-v2';
const ASSETS = ['/pocket/', '/pocket/index.html', '/pocket/manifest.webmanifest', '/pocket/icon-192.png', '/pocket/icon-512.png'];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE_NAME).then((c) => c.addAll(ASSETS)).catch(() => {}));
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (e) => {
  if (e.request.url.includes('api.php')) return;
  e.respondWith(fetch(e.request).catch(() => caches.match(e.request)));
});
