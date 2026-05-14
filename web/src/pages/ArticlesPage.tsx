import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { apiFetch, type ApiEnvelope } from '../api/client';
import { useLocale } from '../i18n/LocaleContext';

type ArticleRow = {
  id: number;
  title: string;
  slug: string;
  locale?: string;
  category?: string;
};

export function ArticlesPage() {
  const { locale, t } = useLocale();
  const [items, setItems] = useState<ArticleRow[]>([]);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    const q = new URLSearchParams({ locale });
    void (async () => {
      try {
        const res = await apiFetch<ApiEnvelope<ArticleRow[]>>(`/education/articles?${q.toString()}`, {
          method: 'GET',
        });
        setItems(res.data);
      } catch (e) {
        setErr(e instanceof Error ? e.message : 'Erreur');
      }
    })();
  }, [locale]);

  if (err) {
    return <p className="error">{err}</p>;
  }

  return (
    <div className="stack">
      <h1>{t('articles.title')}</h1>
      <p className="muted">
        API locale: <code>{locale}</code>
      </p>
      <ul className="plain card">
        {items.map((a) => (
          <li key={a.id}>
            <Link to={`/articles/${a.slug}`}>{a.title}</Link>
          </li>
        ))}
        {items.length === 0 && <li className="muted">{t('articles.none')}</li>}
      </ul>
    </div>
  );
}
