import { useEffect } from 'react';
import { useAuth } from '../context/AuthContext';
import { useLocale } from '../i18n/LocaleContext';

const DEFAULT_TITLE = 'LADYS AI';
const DEFAULT_ICON = '/favicon-ladys.svg';
const DISCRETE_ICON = '/favicon-discrete.svg';

export function useDiscreteShell(): void {
  const { user } = useAuth();
  const { t } = useLocale();
  const discrete = Boolean(user?.discrete_mode);

  useEffect(() => {
    const link = document.querySelector("link[rel='icon']") as HTMLLinkElement | null;
    const prevTitle = document.title;
    const prevHref = link?.getAttribute('href') ?? DEFAULT_ICON;

    if (discrete) {
      document.title = t('discrete.tabTitle');
      if (link) {
        link.setAttribute('href', DISCRETE_ICON);
      }
    } else {
      document.title = DEFAULT_TITLE;
      if (link) {
        link.setAttribute('href', DEFAULT_ICON);
      }
    }

    return () => {
      document.title = prevTitle;
      if (link) {
        link.setAttribute('href', prevHref);
      }
    };
  }, [discrete, t]);
}
