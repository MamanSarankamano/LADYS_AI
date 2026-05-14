import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import { apiFetch, type ApiEnvelope } from '../api/client';
import { useLocale } from '../i18n/LocaleContext';

type Attachment = { id: number; title: string | null; url: string; mime_type: string | null };

type ArticleDetail = {
  id: number;
  title: string;
  slug: string;
  body: string | null;
  audio_url?: string | null;
  attachments?: Attachment[];
};

export function ArticleShowPage() {
  const { slug } = useParams<{ slug: string }>();
  const { t } = useLocale();
  const [article, setArticle] = useState<ArticleDetail | null>(null);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    if (!slug) {
      return;
    }
    void (async () => {
      try {
        const res = await apiFetch<ApiEnvelope<ArticleDetail>>(`/education/articles/${encodeURIComponent(slug)}`, {
          method: 'GET',
        });
        setArticle(res.data);
      } catch (e) {
        setErr(e instanceof Error ? e.message : 'Erreur');
      }
    })();
  }, [slug]);

  if (err) {
    return <p className="error">{err}</p>;
  }
  if (!article) {
    return <p className="muted">…</p>;
  }

  return (
    <article className="stack card">
      <h1>{article.title}</h1>
      {article.body && <pre className="body">{article.body}</pre>}
      {article.audio_url && (
        <div className="stack">
          <h2>{t('article.audio')}</h2>
          <audio controls src={article.audio_url} />
        </div>
      )}
      {article.attachments && article.attachments.length > 0 && (
        <div className="stack">
          <h2>{t('article.attachments')}</h2>
          <ul className="plain">
            {article.attachments.map((at) => (
              <li key={at.id}>
                <a href={at.url} target="_blank" rel="noreferrer">
                  {at.title || at.url}
                </a>
                {at.mime_type && <span className="muted"> ({at.mime_type})</span>}
              </li>
            ))}
          </ul>
        </div>
      )}
    </article>
  );
}
