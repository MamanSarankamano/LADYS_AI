# Base de données : équivalence PostgreSQL → MySQL / Laravel

Le script fourni cible **PostgreSQL 16+** (CITEXT, JSONB, GIN, RLS, `pgcrypto`, triggers PL/pgSQL, vues matérialisées, `REVOKE`/`GRANT`).

Le projet **LADYS AI** utilise **MySQL** et **Laravel** : l’équivalent est réparti entre **migrations** (`database/migrations/2026_05_21_*`), **modèles Eloquent**, **observateurs** et la **couche applicative**.

## Correspondance des noms (script → implémentation)

| Élément d’origine | Implémentation actuelle |
|-------------------|-------------------------|
| `utilisateurs` | Table Laravel `users` (colonnes étendues : prénom, nom, téléphone chiffré, statut, `deleted_at`) |
| `mot_de_passe_hash` | Colonne `password` (hash Laravel) + contrainte longueur minimale **MySQL uniquement** |
| `citext` / normalisation email | Mutateur `User::setEmailAttribute` + collation habituelle `utf8mb4_unicode_ci` |
| `telephone` + chiffrement BYTEA | Colonne unique `phone` avec cast **`encrypted`** (clé `APP_KEY`) — pas de `pgcrypto` en base |
| `profils_sante` | Table `health_profiles` (`allergies`, `known_conditions` en **encrypted**) |
| `cycles_menstruels` | `menstrual_cycles` + contrainte d’unicité `(user_id, cycle_start)` |
| `grossesses` | `pregnancies` + contrôle des dates (MySQL `CHECK`) |
| `videos` | `videos` + contrôle URL `http(s)` (MySQL `CHECK`) |
| `predictions_ia` / `ia_conversations` | `ai_predictions`, `ai_conversations` + contrôles `JSON_TYPE` (**MySQL**) |
| `recommandations_ia` | `ai_recommendations` |
| `rappels` | `reminders` |
| `notifications` (métier) | Table **`ladys_notifications`** pour ne pas confondre avec les notifications Laravel (`notifications` si driver database) |
| `sessions` (JWT / refresh) | Table **`auth_sessions`** — la table Laravel `sessions` reste celle du **session driver** fichier/DB |
| `password_resets` | Table Laravel `password_reset_tokens` + colonne `expires_at` + `CHECK` (MySQL) |
| `audit_logs` + triggers | Table `audit_logs` + **`App\Observers\AuditObserver`** (pas de triggers SQL pour rester portable avec SQLite en tests) |
| RLS (`current_setting('app.user_id')`) | **Non disponible sous MySQL** : à reproduire via **Policies**, scopes globaux et filtrage `user_id` dans les requêtes / middleware |
| Vues matérialisées `stats_cycles` | Vue **`menstrual_cycle_stats`** (non matérialisée) : recalcul à la lecture ; un job planifié pourra alimenter une table cache si besoin |
| `vue_utilisatrices_actives` | Vue **`active_users`** |
| `REVOKE` / rôle `ladys_admin` | **Hors migrations** : à appliquer sur l’instance MySQL (compte applicatif dédié, moindre privilège) |

## Imperfections corrigées dans le script d’origine

1. **Conflit de nom `sessions`** : renommé en `auth_sessions` pour coexister avec la session HTTP Laravel.
2. **Chiffrement en trigger avec `current_setting('app.encryption_key')`** : non portable et fragile ; remplacé par le **chiffrement Laravel** (`encrypted`).
3. **Soft delete `BEFORE DELETE` sur `utilisateurs`** : doublon avec une logique applicative ; remplacé par **`SoftDeletes`** sur `User`.
4. **`EXECUTE FUNCTION` / procédures PostgreSQL** : portées vers **PHP** (observers, futurs jobs).
5. **Tests SQLite** : contraintes `CHECK` spécifiques MySQL (REGEXP, `JSON_TYPE`) appliquées **uniquement si le driver est `mysql`**.

## Fichiers à consulter

- Migrations : `database/migrations/2026_05_21_*.php`
- Audit & alerte critique IA : `app/Observers/AuditObserver.php`
- Modèles : `app/Models/*.php`
- Note : `database/reference/README.txt`
