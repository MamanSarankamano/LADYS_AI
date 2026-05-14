import { apiFetch, type ApiEnvelope } from '../api/client';

function urlBase64ToUint8Array(base64String: string): Uint8Array {
  const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
  const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
  const rawData = atob(base64);
  const outputArray = new Uint8Array(rawData.length);
  for (let i = 0; i < rawData.length; i += 1) {
    outputArray[i] = rawData.charCodeAt(i);
  }
  return outputArray;
}

export async function registerWebPushOnDevice(): Promise<void> {
  const vapid = await apiFetch<ApiEnvelope<{ public_key: string; configured: boolean }>>(
    '/notifications/web-push/vapid-key',
    { method: 'GET' },
  );
  if (!vapid.data.configured || !vapid.data.public_key) {
    throw new Error('VAPID_NOT_CONFIGURED');
  }

  const reg = await navigator.serviceWorker.register('/sw.js');
  await navigator.serviceWorker.ready;

  const sub = await reg.pushManager.subscribe({
    userVisibleOnly: true,
    applicationServerKey: urlBase64ToUint8Array(vapid.data.public_key),
  });

  const json = sub.toJSON();
  if (!json.endpoint || !json.keys?.p256dh || !json.keys?.auth) {
    throw new Error('SUBSCRIPTION_INCOMPLETE');
  }

  await apiFetch('/notifications/web-push/subscribe', {
    method: 'POST',
    json: {
      endpoint: json.endpoint,
      keys: { p256dh: json.keys.p256dh, auth: json.keys.auth },
      content_encoding: 'aesgcm',
    },
  });
}
