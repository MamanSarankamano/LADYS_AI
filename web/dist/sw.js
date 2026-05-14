/* Service worker — Web Push (payload JSON { title, body, tag }) */
self.addEventListener('push', (event) => {
  let payload = { title: 'LADYS', body: '', tag: 'ladys' };
  try {
    if (event.data) {
      payload = { ...payload, ...event.data.json() };
    }
  } catch {
    /* garde le défaut */
  }
  event.waitUntil(
    self.registration.showNotification(payload.title, {
      body: payload.body,
      tag: payload.tag || 'ladys',
    }),
  );
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  event.waitUntil(clients.openWindow('/'));
});
