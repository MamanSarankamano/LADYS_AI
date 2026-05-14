import { useEffect, useState, type FormEvent } from 'react';
import { apiFetch, type ApiEnvelope } from '../api/client';
import { useLocale } from '../i18n/LocaleContext';

type Cycle = { id: number; cycle_start: string; cycle_end: string | null; cycle_length_days: number | null };

type Predictions = {
  next_period_estimate: string | null;
  ovulation_estimate: string | null;
  avg_cycle_length_days: number | null;
  irregular: boolean;
  irregular_reason: string | null;
};

export function CalendarPage() {
  const { t } = useLocale();
  const [cycles, setCycles] = useState<Cycle[]>([]);
  const [pred, setPred] = useState<Predictions | null>(null);
  const [cycleStart, setCycleStart] = useState('');
  const [cycleEnd, setCycleEnd] = useState('');
  const [err, setErr] = useState<string | null>(null);

  async function load(): Promise<void> {
    const [cRes, pRes] = await Promise.all([
      apiFetch<ApiEnvelope<Cycle[]>>('/health-tracking/cycles', { method: 'GET' }),
      apiFetch<ApiEnvelope<Predictions>>('/health-tracking/cycles/predictions', { method: 'GET' }),
    ]);
    setCycles(cRes.data);
    setPred(pRes.data);
  }

  useEffect(() => {
    void load().catch((e: unknown) => setErr(e instanceof Error ? e.message : 'Erreur'));
  }, []);

  async function onSubmit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setErr(null);
    try {
      await apiFetch('/health-tracking/cycles', {
        method: 'POST',
        json: {
          cycle_start: cycleStart,
          cycle_end: cycleEnd || null,
        },
      });
      setCycleStart('');
      setCycleEnd('');
      await load();
    } catch (ex) {
      setErr(ex instanceof Error ? ex.message : 'Erreur');
    }
  }

  return (
    <div className="stack">
      <h1>{t('calendar.title')}</h1>
      {err && <p className="error">{err}</p>}
      <div className="grid-2">
        <form className="card stack" onSubmit={(e) => void onSubmit(e)}>
          <h2>{t('calendar.addCycle')}</h2>
          <label>
            {t('calendar.cycleStart')}
            <input type="date" value={cycleStart} onChange={(e) => setCycleStart(e.target.value)} required />
          </label>
          <label>
            {t('calendar.cycleEnd')}
            <input type="date" value={cycleEnd} onChange={(e) => setCycleEnd(e.target.value)} />
          </label>
          <button type="submit">{t('calendar.save')}</button>
        </form>
        <div className="card stack">
          <h2>{t('calendar.predictions')}</h2>
          {pred ? (
            <>
              <p>
                <span className="muted">{t('dashboard.nextPeriod')}</span>
                <br />
                {pred.next_period_estimate ?? '—'}
              </p>
              <p>
                <span className="muted">{t('dashboard.ovulation')}</span>
                <br />
                {pred.ovulation_estimate ?? '—'}
              </p>
              <p>
                <span className="muted">{t('calendar.avgLength')}</span>
                <br />
                {pred.avg_cycle_length_days ?? '—'}
              </p>
            </>
          ) : (
            <p className="muted">…</p>
          )}
        </div>
      </div>
      <div className="card stack">
        <h2>{t('calendar.history')}</h2>
        <ul className="plain">
          {cycles.map((c) => (
            <li key={c.id}>
              {c.cycle_start}
              {c.cycle_end ? ` → ${c.cycle_end}` : ''}
              {c.cycle_length_days != null ? ` (${c.cycle_length_days} j)` : ''}
            </li>
          ))}
          {cycles.length === 0 && <li className="muted">—</li>}
        </ul>
      </div>
    </div>
  );
}
