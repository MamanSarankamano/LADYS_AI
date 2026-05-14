const API_BASE = import.meta.env.VITE_API_BASE ?? '/api/v1';

export type ApiEnvelope<T> = { data: T; meta?: Record<string, unknown> };
export type ApiErrorBody = { message: string; errors?: Record<string, string[]> };

function getToken(): string | null {
  return localStorage.getItem('ladys_token');
}

export function setToken(token: string | null): void {
  if (token) {
    localStorage.setItem('ladys_token', token);
  } else {
    localStorage.removeItem('ladys_token');
  }
}

export async function apiFetch<T>(
  path: string,
  init: RequestInit & { json?: unknown } = {},
): Promise<T> {
  const { json, ...rest } = init;
  const headers = new Headers(rest.headers);
  headers.set('Accept', 'application/json');
  if (json !== undefined) {
    headers.set('Content-Type', 'application/json');
  }
  const token = getToken();
  if (token) {
    headers.set('Authorization', `Bearer ${token}`);
  }

  const res = await fetch(`${API_BASE}${path}`, {
    ...rest,
    headers,
    body: json !== undefined ? JSON.stringify(json) : rest.body,
  });

  const text = await res.text();
  let parsed: unknown = null;
  if (text) {
    try {
      parsed = JSON.parse(text) as unknown;
    } catch {
      throw new Error(text || res.statusText);
    }
  }

  if (!res.ok) {
    const err = parsed as ApiErrorBody | null;
    throw new Error(err?.message ?? res.statusText);
  }

  return parsed as T;
}

export function apiUrl(path: string): string {
  return `${API_BASE}${path}`;
}
