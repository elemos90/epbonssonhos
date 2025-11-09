const CACHE_NAME = 'epbs-v1.0.0';
const urlsToCache = [
  '/',
  '/assets/css/main.css',
  '/assets/css/responsive.css',
  '/assets/css/improvements.css',
  '/assets/css/header-fix.css',
  '/assets/js/main.js',
  '/assets/js/slider.js',
  '/assets/images/icons/icon-192x192.png',
  '/assets/images/icons/icon-512x512.png'
];

// Instalar Service Worker e fazer cache dos recursos
self.addEventListener('install', event => {
  console.log('[ServiceWorker] Instalando...');
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('[ServiceWorker] Cache aberto');
        return cache.addAll(urlsToCache);
      })
      .then(() => {
        console.log('[ServiceWorker] Todos os recursos em cache');
        return self.skipWaiting();
      })
      .catch(err => {
        console.error('[ServiceWorker] Erro ao cachear:', err);
      })
  );
});

// Ativar Service Worker e limpar caches antigos
self.addEventListener('activate', event => {
  console.log('[ServiceWorker] Ativando...');
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            console.log('[ServiceWorker] Removendo cache antigo:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => {
      console.log('[ServiceWorker] Ativado e pronto!');
      return self.clients.claim();
    })
  );
});

// Estratégia: Network First, fallback para Cache
self.addEventListener('fetch', event => {
  const { request } = event;
  
  // Ignorar requisições que não são GET
  if (request.method !== 'GET') {
    return;
  }
  
  // Ignorar requisições para admin
  if (request.url.includes('/admin/')) {
    return;
  }
  
  event.respondWith(
    fetch(request)
      .then(response => {
        // Se a resposta é válida, cachear e retornar
        if (response && response.status === 200) {
          const responseToCache = response.clone();
          caches.open(CACHE_NAME).then(cache => {
            cache.put(request, responseToCache);
          });
        }
        return response;
      })
      .catch(() => {
        // Se falhar (offline), buscar do cache
        return caches.match(request).then(cachedResponse => {
          if (cachedResponse) {
            return cachedResponse;
          }
          
          // Se não houver cache, retornar página offline
          if (request.headers.get('accept').includes('text/html')) {
            return caches.match('/offline.html');
          }
        });
      })
  );
});

// Mensagens do cliente
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
  
  if (event.data && event.data.type === 'GET_VERSION') {
    event.ports[0].postMessage({ version: CACHE_NAME });
  }
});

// Sincronização em background (quando voltar online)
self.addEventListener('sync', event => {
  if (event.tag === 'sync-data') {
    event.waitUntil(syncData());
  }
});

async function syncData() {
  console.log('[ServiceWorker] Sincronizando dados...');
  // Implementar lógica de sincronização se necessário
}

// Notificações Push (futuro)
self.addEventListener('push', event => {
  const options = {
    body: event.data ? event.data.text() : 'Nova notificação da Escola',
    icon: '/assets/images/icons/icon-192x192.png',
    badge: '/assets/images/icons/badge-72x72.png',
    vibrate: [200, 100, 200],
    tag: 'escola-notification',
    requireInteraction: false
  };
  
  event.waitUntil(
    self.registration.showNotification('Escola Privada Bons Sonhos', options)
  );
});

// Clique em notificação
self.addEventListener('notificationclick', event => {
  event.notification.close();
  event.waitUntil(
    clients.openWindow('/')
  );
});
