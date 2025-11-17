const CACHE = 'house-unlimited-v1';
const assets = [
  '/',
  '/index.php',
  '/agent.php',
  '/assets/css/style.css',
  '/assets/js/main.js'
];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(CACHE).then(cache => cache.addAll(assets)));
});

self.addEventListener('fetch', e => {
  e.respondWith(caches.match(e.request).then(res => res || fetch(e.request)));
});