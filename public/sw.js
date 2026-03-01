const CACHE_NAME = 'trimulyo-pwa-v1';
const urlsToCache = [
    '/',
    '/logo.webp',
    '/build/assets/app.css', // Note: build paths might change, this is a rough target
    '/build/assets/app.js'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                // Try to cache core assets, but don't fail if one is missing
                return cache.addAll(urlsToCache).catch(err => console.log('Some assets failed to cache', err));
            })
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                // Cache hit - return response
                if (response) {
                    return response;
                }
                return fetch(event.request);
            })
    );
});

self.addEventListener('activate', event => {
    const cacheWhitelist = [CACHE_NAME];
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheWhitelist.indexOf(cacheName) === -1) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});