import { useState, type FormEvent } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useLocale } from '../i18n/LocaleContext';

export function LoginPage() {
  const { login } = useAuth();
  const { t } = useLocale();
  const nav = useNavigate();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [err, setErr] = useState<string | null>(null);

  async function onSubmit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setErr(null);
    try {
      await login(email, password);
      nav('/dashboard', { replace: true });
    } catch (ex) {
      setErr(ex instanceof Error ? ex.message : 'Erreur');
    }
  }

  return (
    <div className="layout stack">
      <div className="card" style={{ maxWidth: 420, margin: '2rem auto' }}>
        <h1>{t('auth.loginTitle')}</h1>
        <form className="stack" onSubmit={(e) => void onSubmit(e)}>
          <label>
            {t('auth.email')}
            <input value={email} onChange={(e) => setEmail(e.target.value)} type="email" required autoComplete="email" />
          </label>
          <label>
            {t('auth.password')}
            <input
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              type="password"
              required
              autoComplete="current-password"
            />
          </label>
          {err && <p className="error">{err}</p>}
          <button type="submit">{t('auth.submitLogin')}</button>
        </form>
        <p className="muted">
          <Link to="/register">{t('auth.needAccount')}</Link>
        </p>
      </div>
    </div>
  );
}
