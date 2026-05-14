import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useState,
  type ReactNode,
} from 'react';
import { apiFetch, setToken, type ApiEnvelope } from '../api/client';

export type AuthUser = {
  id: number;
  email: string;
  name: string;
  discrete_mode?: boolean;
  preferred_locale?: string | null;
  roles?: { slug: string; name?: string }[];
};

type AuthCtx = {
  user: AuthUser | null;
  token: string | null;
  loading: boolean;
  login: (email: string, password: string) => Promise<void>;
  register: (payload: {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
  }) => Promise<void>;
  logout: () => void;
  refreshUser: () => Promise<void>;
  patchDiscrete: (value: boolean) => Promise<void>;
};

const AuthContext = createContext<AuthCtx | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [token, setTokenState] = useState<string | null>(() => localStorage.getItem('ladys_token'));
  const [loading, setLoading] = useState(true);

  const refreshUser = useCallback(async () => {
    const t = localStorage.getItem('ladys_token');
    if (!t) {
      setUser(null);
      setLoading(false);

      return;
    }
    try {
      const res = await apiFetch<ApiEnvelope<AuthUser>>('/auth/me', { method: 'GET' });
      setUser(res.data);
    } catch {
      setToken(null);
      setTokenState(null);
      setUser(null);
    } finally {
      setLoading(false);
    }
  }, []);

  const login = useCallback(async (email: string, password: string) => {
    const res = await apiFetch<ApiEnvelope<{ user: AuthUser; token: string }>>('/auth/login', {
      method: 'POST',
      json: { email, password },
    });
    setToken(res.data.token);
    setTokenState(res.data.token);
    setUser(res.data.user);
    setLoading(false);
  }, []);

  const register = useCallback(
    async (payload: {
      name: string;
      email: string;
      password: string;
      password_confirmation: string;
    }) => {
      const res = await apiFetch<ApiEnvelope<{ user: AuthUser; token: string }>>('/auth/register', {
        method: 'POST',
        json: payload,
      });
      setToken(res.data.token);
      setTokenState(res.data.token);
      setUser(res.data.user);
      setLoading(false);
    },
    [],
  );

  const logout = useCallback(() => {
    void apiFetch('/auth/logout', { method: 'POST' }).catch(() => undefined);
    setToken(null);
    setTokenState(null);
    setUser(null);
  }, []);

  const patchDiscrete = useCallback(async (value: boolean) => {
    await apiFetch('/auth/discrete-mode', { method: 'PATCH', json: { discrete_mode: value } });
    await refreshUser();
  }, [refreshUser]);

  useEffect(() => {
    void refreshUser();
  }, [refreshUser]);

  const value = useMemo(
    () => ({
      user,
      token,
      loading,
      login,
      register,
      logout,
      refreshUser,
      patchDiscrete,
    }),
    [user, token, loading, login, register, logout, refreshUser, patchDiscrete],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthCtx {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth outside AuthProvider');
  }

  return ctx;
}
