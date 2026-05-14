import { createContext, useCallback, useContext, useMemo, useState, type ReactNode } from 'react';
import { pickLocale, translate, type UILocale } from './messages';

type LocaleCtx = {
  locale: UILocale;
  setLocale: (l: UILocale) => void;
  t: (key: string) => string;
};

const LocaleContext = createContext<LocaleCtx | null>(null);

const STORAGE_KEY = 'ladys_ui_locale';

export function LocaleProvider({ children }: { children: ReactNode }) {
  const [locale, setLocaleState] = useState<UILocale>(() => {
    const raw = localStorage.getItem(STORAGE_KEY);
    return pickLocale(raw);
  });

  const setLocale = useCallback((l: UILocale) => {
    setLocaleState(l);
    localStorage.setItem(STORAGE_KEY, l);
  }, []);

  const t = useCallback((key: string) => translate(locale, key), [locale]);

  const value = useMemo(() => ({ locale, setLocale, t }), [locale, setLocale, t]);

  return <LocaleContext.Provider value={value}>{children}</LocaleContext.Provider>;
}

export function useLocale(): LocaleCtx {
  const ctx = useContext(LocaleContext);
  if (!ctx) {
    throw new Error('useLocale outside LocaleProvider');
  }

  return ctx;
}
