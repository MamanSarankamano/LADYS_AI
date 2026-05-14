import { useState, type FormEvent } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useLocale } from '../i18n/LocaleContext';

export function RegisterPage() {
  const { register } = useAuth();
  const { t } = useLocale();
  const nav = useNavigate();
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirmation, setPasswordConfirmation] = useState('');
  const [err, setErr] = useState<string | null>(null);

  async function onSubmit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setErr(null);
    try {
      await register({ name, email, password, password_confirmation: passwordConfirmation });
      nav('/dashboard', { replace: true });
    } catch (ex) {
      setErr(ex instanceof Error ? ex.message : 'Erreur');
    }
  }

  return (
    <div className="layout stack">
      <div className="card" style={{ maxWidth: 420, margin: '2rem auto' }}>
        <h1>{t('auth.registerTitle')}</h1>
        <form className="stack" onSubmit={(e) => void onSubmit(e)}>
          <label>
            {t('auth.name')}
            <input value={name} onChange={(e) => setName(e.target.value)} required />
          </label>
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
              autoComplete="new-password"
            />
          </label>
          <label>
            {t('auth.passwordConfirm')}
            <input
              value={passwordConfirmation}
              onChange={(e) => setPasswordConfirmation(e.target.value)}
              type="password"
              required
              autoComplete="new-password"
            />
          </label>
          {err && <p className="error">{err}</p>}
          <button type="submit">{t('auth.submitRegister')}</button>
        </form>
        <p className="muted">
          <Link to="/login">{t('auth.haveAccount')}</Link>
        </p>
      </div>
    </div>
  );
}
