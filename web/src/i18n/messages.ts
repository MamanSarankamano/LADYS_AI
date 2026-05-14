export type UILocale = 'fr' | 'sus' | 'fuf' | 'emk';

type Msg = Record<string, string | Msg>;

const fr: Msg = {
  app: { name: 'LADYS AI', tagline: 'Comprendre son corps, protéger son avenir.' },
  nav: {
    dashboard: 'Tableau de bord',
    calendar: 'Calendrier',
    articles: 'Articles',
    settings: 'Réglages',
    logout: 'Déconnexion',
    login: 'Connexion',
  },
  auth: {
    loginTitle: 'Connexion',
    registerTitle: 'Créer un compte',
    email: 'E-mail',
    password: 'Mot de passe',
    passwordConfirm: 'Confirmer le mot de passe',
    name: 'Nom affiché',
    submitLogin: 'Se connecter',
    submitRegister: "S'inscrire",
    needAccount: 'Pas encore de compte ? Inscription',
    haveAccount: 'Déjà un compte ? Connexion',
  },
  dashboard: {
    title: 'Tableau de bord',
    nextPeriod: 'Prochaines règles (estimation)',
    ovulation: 'Ovulation (estimation)',
    articles: 'À lire',
    notifications: 'Notifications récentes',
    irregular: 'Cycles irréguliers',
  },
  calendar: {
    title: 'Calendrier des cycles',
    addCycle: 'Enregistrer un cycle',
    cycleStart: 'Début des règles',
    cycleEnd: 'Fin (optionnel)',
    save: 'Enregistrer',
    history: 'Historique',
    predictions: 'Prévisions',
    avgLength: 'Durée moyenne (jours)',
  },
  articles: {
    title: 'Articles',
    read: 'Lire',
    none: 'Aucun article pour cette langue.',
  },
  article: {
    attachments: 'Pièces jointes',
    audio: 'Audio',
  },
  settings: {
    title: 'Réglages',
    discrete: 'Mode discret (titre d’onglet et icône neutres)',
    localeUi: 'Langue de l’interface',
    localeHint: 'Soussou, Pular, Malinké : interface traduite ; le contenu éditorial suit la langue choisie pour les articles (API).',
    push: 'Notifications dans le navigateur (Web Push)',
    pushEnable: 'Activer les notifications',
    pushNeedVapid: 'Le serveur doit exposer des clés VAPID (voir .env backend).',
    pushDenied: 'Permission refusée dans le navigateur.',
    prefs: 'Préférences de rappels',
    remindPeriod: 'Rappels cycle',
    remindPregnancy: 'Rappels grossesse',
    saveProfile: 'Enregistrer la langue (profil API)',
    saved: 'Enregistré.',
  },
  discrete: {
    tabTitle: 'Agenda',
  },
};

const sus: Msg = {
  app: { name: 'LADYS AI', tagline: 'A ye kɔnɔnw ni i bɛɛ to ka di.' },
  nav: {
    dashboard: 'Fɛnw ye',
    calendar: 'Kalandiri',
    articles: 'Sɛbɛnw',
    settings: 'Sɛtɛn',
    logout: 'Bɔ a la',
    login: 'Don a la',
  },
  auth: {
    loginTitle: 'Don a la',
    registerTitle: 'Kɛ konti kura',
    email: 'Imɛli',
    password: 'Sɛcrɛ',
    passwordConfirm: 'Sɛcrɛ labɛn',
    name: 'Tɔgɔ',
    submitLogin: 'Don',
    submitRegister: 'Deli',
    needAccount: 'Konti tɛ ? Deli',
    haveAccount: 'Konti bɛ ? Don',
  },
  dashboard: {
    title: 'Fɛnw ye',
    nextPeriod: 'Sanfɛla don (hakilina)',
    ovulation: 'Ovulasyon (hakilina)',
    articles: 'Kalan',
    notifications: 'Kibaruw',
    irregular: 'Kalandiri tɛ kelen ye',
  },
  calendar: {
    title: 'Kalandiri',
    addCycle: 'Kalandiri don',
    cycleStart: 'Damini don',
    cycleEnd: 'Banbali (ni b’a fɛ)',
    save: 'Don',
    history: 'Tariki',
    predictions: 'Hakilinaw',
    avgLength: 'Tile hakɛ (ɔridɔ)',
  },
  articles: {
    title: 'Sɛbɛnw',
    read: 'Kalan',
    none: 'Sɛbɛn si tɛ nin kan na.',
  },
  article: {
    attachments: 'Fɛnw minnu bɛ fara',
    audio: 'Kan',
  },
  settings: {
    title: 'Sɛtɛn',
    discrete: 'Nɔnɔn sɔgɔmada (tɔgɔ ni jate)',
    localeUi: 'Kan (interface)',
    localeHint: 'Soussou, Pular, Malinké.',
    push: 'Internetu kibaruw (Web Push)',
    pushEnable: 'Kibaruw don',
    pushNeedVapid: 'Sɛrɛwɛri ka kan ka VAPID di.',
    pushDenied: 'Layidu ma di.',
    prefs: 'Hakilijɛ',
    remindPeriod: 'Kalandiri',
    remindPregnancy: 'Denmisɛnya',
    saveProfile: 'Kan don (API)',
    saved: 'Donna.',
  },
  discrete: {
    tabTitle: 'Agenda',
  },
};

const fuf: Msg = {
  app: { name: 'LADYS AI', tagline: 'Anndal e ɓoodu maa, hisnagol maa.' },
  nav: {
    dashboard: 'Jaɓɓorgo',
    calendar: 'Almanaka',
    articles: 'Winndere',
    settings: 'Teelte',
    logout: 'Yaltude',
    login: 'Seede',
  },
  auth: {
    loginTitle: 'Seede',
    registerTitle: 'Sosde konte',
    email: 'Imel',
    password: 'Finnde',
    passwordConfirm: 'Adii finnde',
    name: 'Innde',
    submitLogin: 'Seede',
    submitRegister: 'Winndude',
    needAccount: 'Konte woodi ? Winndude',
    haveAccount: 'Konte woodi ? Seede',
  },
  dashboard: {
    title: 'Jaɓɓorgo',
    nextPeriod: 'Ballal ganndal (tannugol)',
    ovulation: 'Ovulasyon (tannugol)',
    articles: 'Janngirde',
    notifications: 'Kibeeruuji',
    irregular: 'Almanakaaji ɓeewɗi',
  },
  calendar: {
    title: 'Almanaka',
    addCycle: 'Ɓeydu almanaka',
    cycleStart: 'Ballal fuɗɗoore',
    cycleEnd: 'Gasnude (so aɗi yiɗi)',
    save: 'Danndude',
    history: 'Tariha',
    predictions: 'Tannugol',
    avgLength: 'Njelooɗi hakkee (ballal)',
  },
  articles: {
    title: 'Winndere',
    read: 'Janngude',
    none: 'Winnde woodi e ɗee ɗemngal.',
  },
  article: {
    attachments: 'Ɓeyɗeɗe',
    audio: 'Ongo',
  },
  settings: {
    title: 'Teelte',
    discrete: 'Neldungol heen (innde e natal)',
    localeUi: 'Ɗemngal (interface)',
    localeHint: 'Soussou, Pular, Malinké.',
    push: 'Kibeeruuji lowre (Web Push)',
    pushEnable: 'Hurminde kibeeruuji',
    pushNeedVapid: 'Sarworde ena naamnii VAPID.',
    pushDenied: 'Yoɓɓineede salminaama.',
    prefs: 'Cuɓɓagol',
    remindPeriod: 'Almanaka',
    remindPregnancy: 'Dimmiraagu',
    saveProfile: 'Danndude ɗemngal (API)',
    saved: 'Danndaama.',
  },
  discrete: {
    tabTitle: 'Almanaka',
  },
};

const emk: Msg = {
  app: { name: 'LADYS AI', tagline: 'Aw ka faamu i fari, ka a ta i sɔrɔ.' },
  nav: {
    dashboard: 'Fɛnw bɛɛ ye',
    calendar: 'Kalandiri',
    articles: 'Sɛbɛnw',
    settings: 'Sɛtɛni',
    logout: 'Bɔ',
    login: 'Don',
  },
  auth: {
    loginTitle: 'Don',
    registerTitle: 'Kɛ konti kura',
    email: 'Imɛli',
    password: 'Sikirɛti',
    passwordConfirm: 'Sikirɛti labɛn',
    name: 'Tɔgɔ',
    submitLogin: 'Don',
    submitRegister: 'Deli',
    needAccount: 'Konti tɛ ? Deli',
    haveAccount: 'Konti bɛ ? Don',
  },
  dashboard: {
    title: 'Fɛnw bɛɛ ye',
    nextPeriod: 'Sanfɛla don (hakilina)',
    ovulation: 'Ovulasyon (hakilina)',
    articles: 'Kalan',
    notifications: 'Kibaruw',
    irregular: 'Kalandiriw tɛ kelen ye',
  },
  calendar: {
    title: 'Kalandiri',
    addCycle: 'Kalandiri don',
    cycleStart: 'Damini don',
    cycleEnd: 'Banbali (ni b’a fɛ)',
    save: 'Don',
    history: 'Tariki',
    predictions: 'Hakilinaw',
    avgLength: 'Tile hakɛ (don)',
  },
  articles: {
    title: 'Sɛbɛnw',
    read: 'Kalan',
    none: 'Sɛbɛn si tɛ nin kan na.',
  },
  article: {
    attachments: 'Fɛnw minnu farala',
    audio: 'Kan',
  },
  settings: {
    title: 'Sɛtɛni',
    discrete: 'Nɔgɔlen sɔgɔmada (tɔgɔ ni jate)',
    localeUi: 'Kan (interface)',
    localeHint: 'Soussou, Pular, Malinké.',
    push: 'Internetu kibaruw (Web Push)',
    pushEnable: 'Kibaruw don',
    pushNeedVapid: 'Sɛrɛwɛri ka kan ka VAPID di.',
    pushDenied: 'Layidu ma di.',
    prefs: 'Hakilijɛ',
    remindPeriod: 'Kalandiri',
    remindPregnancy: 'Denmisɛnya',
    saveProfile: 'Kan don (API)',
    saved: 'Donna.',
  },
  discrete: {
    tabTitle: 'Agenda',
  },
};

export const uiMessages: Record<UILocale, Msg> = { fr, sus, fuf, emk };

export function pickLocale(code: string | null | undefined): UILocale {
  const c = (code ?? 'fr').toLowerCase();
  if (c === 'sus' || c === 'soussou') {
    return 'sus';
  }
  if (c === 'fuf' || c === 'pular' || c === 'ful') {
    return 'fuf';
  }
  if (c === 'emk' || c === 'maninka' || c === 'malinke') {
    return 'emk';
  }

  return 'fr';
}

function deepGet(obj: Msg | string | undefined, parts: string[]): string | undefined {
  if (obj === undefined) {
    return undefined;
  }
  if (parts.length === 0) {
    return typeof obj === 'string' ? obj : undefined;
  }
  const [head, ...tail] = parts;
  if (typeof obj === 'string') {
    return undefined;
  }
  const next = obj[head];

  return deepGet(next as Msg | string | undefined, tail);
}

export function translate(locale: UILocale, key: string): string {
  const parts = key.split('.');
  return (
    deepGet(uiMessages[locale], parts) ??
    deepGet(uiMessages.fr, parts) ??
    key
  );
}
