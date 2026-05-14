import { NavLink, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useLocale } from '../i18n/LocaleContext';
import { useDiscreteShell } from '../hooks/useDiscreteShell';

export function AppLayout() {
  const { user, logout } = useAuth();
  const { t } = useLocale();
  useDiscreteShell();

  return (
    <div className="layout">
      <header className="nav">
        <strong>{t('app.name')}</strong>
        <nav className="nav-links">
          <NavLink to="/dashboard" className={({ isActive }) => (isActive ? 'active' : '')}>
            {t('nav.dashboard')}
          </NavLink>
          <NavLink to="/calendar" className={({ isActive }) => (isActive ? 'active' : '')}>
            {t('nav.calendar')}
          </NavLink>
          <NavLink to="/articles" className={({ isActive }) => (isActive ? 'active' : '')}>
            {t('nav.articles')}
          </NavLink>
          <NavLink to="/settings" className={({ isActive }) => (isActive ? 'active' : '')}>
            {t('nav.settings')}
          </NavLink>
          {user && (
            <button type="button" className="secondary" onClick={logout}>
              {t('nav.logout')}
            </button>
          )}
        </nav>
      </header>
      <Outlet />
    </div>
  );
}
