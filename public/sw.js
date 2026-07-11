const CACHE_NAME = 'kt-sukaresik-v1';
const urlsToCache = [
    '/',
    '/profil',
    '/berita',
    '/galeri',
    '/agenda',
    '/anggota',
    '/kontak',
    '/manifest.json',
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
    );
    self.skipWaiting();
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames =>
            Promise.all(
                cacheNames
                    .filter(name => name !== CACHE_NAME)
                    .map(name => caches.delete(name))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response =>
                response || fetch(event.request).then(fetchResponse =>
                    caches.open(CACHE_NAME).then(cache => {
                        if (event.request.method === 'GET') {
                            cache.put(event.request, fetchResponse.clone());
                        }
                        return fetchResponse;
                    })
                )
            )
            .catch(() => caches.match('/'))
    );
});
