import { useCallback, useEffect, useState } from 'react';
import { apiFetch, type ApiEnvelope } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { useLocale } from '../i18n/LocaleContext';
import { pickLocale, type UILocale } from '../i18n/messages';
import { registerWebPushOnDevice } from '../push/webPush';

type Prefs = {
  remind_period: boolean;
  remind_pregnancy: boolean;
  remind_vaccination: boolean;
  personalized_tips: boolean;
  health_alerts: boolean;
};

export function SettingsPage() {
  const { user, refreshUser, patchDiscrete } = useAuth();
  const { locale, setLocale, t } = useLocale();
  const [prefs, setPrefs] = useState<Prefs | null>(null);
  const [discrete, setDiscrete] = useState(false);
  const [msg, setMsg] = useState<string | null>(null);
  const [err, setErr] = useState<string | null>(null);

  const loadPrefs = useCallback(async () => {
    const res = await apiFetch<ApiEnvelope<{ preferences: Prefs; discrete_mode: boolean }>>('/notifications/preferences', {
      method: 'GET',
    });
    setPrefs(res.data.preferences);
    setDiscrete(res.data.discrete_mode);
  }, []);

  useEffect(() => {
    void loadPrefs().catch((e: unknown) => setErr(e instanceof Error ? e.message : 'Erreur'));
  }, [loadPrefs]);

  useEffect(() => {
    if (user?.preferred_locale) {
      setLocale(pickLocale(user.preferred_locale));
    }
  }, [user?.preferred_locale, setLocale]);

  async function savePrefs(next: Prefs): Promise<void> {
    setErr(null);
    await apiFetch('/notifications/preferences', { method: 'PUT', json: next });
    setPrefs(next);
    setMsg(t('settings.saved'));
  }

  async function saveProfileLocale(next: UILocale): Promise<void> {
    setErr(null);
    await apiFetch('/auth/profile', { method: 'PUT', json: { preferred_locale: next } });
    setLocale(next);
    await refreshUser();
    setMsg(t('settings.saved'));
  }

  async function toggleDiscrete(v: boolean): Promise<void> {
    setErr(null);
    setDiscrete(v);
    await patchDiscrete(v);
  }

  async function onPushClick(): Promise<void> {
    setErr(null);
    setMsg(null);
    try {
      const perm = await Notification.requestPermission();
      if (perm !== 'granted') {
        setErr(t('settings.pushDenied'));

        return;
      }
      await registerWebPushOnDevice();
      setMsg(t('settings.saved'));
    } catch (e) {
      if (e instanceof Error && e.message === 'VAPID_NOT_CONFIGURED') {
        setErr(t('settings.pushNeedVapid'));
      } else {
        setErr(e instanceof Error ? e.message : 'Web Push');
      }
    }
  }

  if (!prefs) {
    return <p className="muted">…</p>;
  }

  return (
    <div className="stack">
      <h1>{t('settings.title')}</h1>
      {err && <p className="error">{err}</p>}
      {msg && <p className="muted">{msg}</p>}

      <div className="card stack">
        <h2>{t('settings.localeUi')}</h2>
        <p className="muted">{t('settings.localeHint')}</p>
        <select value={locale} onChange={(e) => void saveProfileLocale(e.target.value as UILocale)}>
          <option value="fr">Français</option>
          <option value="sus">Soussou (sus)</option>
          <option value="fuf">Pular / Fulfulde (fuf)</option>
          <option value="emk">Malinké / Maninka (emk)</option>
        </select>
      </div>

      <label className="card stack" style={{ flexDirection: 'row', alignItems: 'center', gap: '0.75rem' }}>
        <input type="checkbox" checked={discrete} onChange={(e) => void toggleDiscrete(e.target.checked)} />
        <span>{t('settings.discrete')}</span>
      </label>

      <div className="card stack">
        <h2>{t('settings.prefs')}</h2>
        {(
          [
            ['remind_period', t('settings.remindPeriod')],
            ['remind_pregnancy', t('settings.remindPregnancy')],
          ] as const
        ).map(([key, label]) => (
          <label key={key} style={{ display: 'flex', gap: '0.5rem', alignItems: 'center' }}>
            <input
              type="checkbox"
              checked={prefs[key]}
              onChange={(e) => void savePrefs({ ...prefs, [key]: e.target.checked })}
            />
            {label}
          </label>
        ))}
      </div>

      <div className="card stack">
        <h2>{t('settings.push')}</h2>
        <button type="button" className="secondary" onClick={() => void onPushClick()}>
          {t('settings.pushEnable')}
        </button>
      </div>
    </div>
  );
}
