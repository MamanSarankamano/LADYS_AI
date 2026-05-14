import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { apiFetch, type ApiEnvelope } from '../api/client';
import { useLocale } from '../i18n/LocaleContext';

type DashboardPayload = {
  predictions: {
    next_period_estimate: string | null;
    ovulation_estimate: string | null;
    avg_cycle_length_days: number | null;
    irregular: boolean;
    irregular_reason: string | null;
  };
  quick_articles: { id: number; title: string; slug: string; locale?: string }[];
  recent_notifications: { id: number; title: string; body: string | null; read_at: string | null }[];
  discrete_mode: boolean;
  slogan: string;
};

export function DashboardPage() {
  const { t } = useLocale();
  const [data, setData] = useState<DashboardPayload | null>(null);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    void (async () => {
      try {
        const res = await apiFetch<ApiEnvelope<DashboardPayload>>('/dashboard', { method: 'GET' });
        setData(res.data);
      } catch (e) {
        setErr(e instanceof Error ? e.message : 'Erreur');
      }
    })();
  }, []);

  if (err) {
    return <p className="error">{err}</p>;
  }
  if (!data) {
    return <p className="muted">…</p>;
  }

  return (
    <div className="stack">
      <h1>{t('dashboard.title')}</h1>
      <p className="muted">{data.slogan}</p>
      <div className="grid-2">
        <div className="card stack">
          <h2>{t('dashboard.nextPeriod')}</h2>
          <p>{data.predictions.next_period_estimate ?? '—'}</p>
          <h2>{t('dashboard.ovulation')}</h2>
          <p>{data.predictions.ovulation_estimate ?? '—'}</p>
          {data.predictions.irregular && (
            <p className="error">
              {t('dashboard.irregular')}: {data.predictions.irregular_reason}
            </p>
          )}
        </div>
        <div className="card stack">
          <h2>{t('dashboard.notifications')}</h2>
          <ul className="plain">
            {data.recent_notifications.map((n) => (
              <li key={n.id}>
                <strong>{n.title}</strong>
                {n.body && <div className="muted">{n.body}</div>}
              </li>
            ))}
            {data.recent_notifications.length === 0 && <li className="muted">—</li>}
          </ul>
        </div>
      </div>
      <div className="card stack">
        <h2>{t('dashboard.articles')}</h2>
        <ul className="plain">
          {data.quick_articles.map((a) => (
            <li key={a.id}>
              <Link to={`/articles/${a.slug}`}>{a.title}</Link>
            </li>
          ))}
          {data.quick_articles.length === 0 && <li className="muted">—</li>}
        </ul>
      </div>
    </div>
  );
}
