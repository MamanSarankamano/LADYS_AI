# Architecture backend — LADYS AI

Ce document décrit l’organisation du dossier `backend/` (Laravel 13, PHP 8.3, MySQL).

## Principes

- **API HTTP versionnée** : préfixe `/api/v1/…`, évolution future `v2` sans casser les clients.
- **Contrôleurs fins** : exposent la couche HTTP ; la logique métier volumineuse vit dans `app/Domains/…/Services/`.
- **Domaines alignés sur le cahier des charges** : chaque bloc fonctionnel a son espace de routes et, progressivement, ses modèles / migrations.
- **Réponses JSON homogènes** : middleware `ForceJsonResponse` ; enveloppe `{ "data": … }` ou `{ "message", "errors" }` via `ApiController`.

## Arborescence utile

```
app/
  Domains/                    # Logique métier par domaine (services injectables)
    ArtificialIntelligence/
    AnonymousQuestions/
    Coaching/
    Community/
    EducationalContent/
    Facilities/
    HealthTracking/
    Identity/
    Notifications/
    Pregnancy/
  Enums/                      # Ex. RoleSlug
  Http/
    Controllers/Api/V1/       # Un sous-dossier par domaine API
    Middleware/
  Models/                     # Eloquent (User, Role, …)
config/
  ladys.php                   # Paramètres métier LADYS (nom, version API, cartographie domaines)
routes/
  api.php                     # Agrège routes/api/v1/*.php
  api/v1/                     # Un fichier par domaine (lisibilité, revues de code)
database/
  migrations/
  seeders/
docs/
  ARCHITECTURE.md
  DATABASE_MYSQL.md            # Équivalence schéma PostgreSQL → MySQL / Laravel
```

## Rôles et sécurité (socle)

- Tables `roles` et pivot `role_user` (plusieurs rôles possibles par compte).
- Enum `App\Enums\RoleSlug` : `admin`, `sage_femme`, `utilisatrice`.
- Méthodes `User::hasRole()` et `User::assignRole()` pour les policies à venir.

## Prochaines étapes techniques suggérées

1. **Laravel Sanctum** (tokens API) + contrôleurs d’auth dans `Identity`.
2. **Form Requests** + **API Resources** par ressource.
3. **Policies** par modèle (contenus, témoignages, questions).
4. **Queues** pour notifications et tâches IA.
5. **Tests Feature** par domaine (même gabarit que `StatusEndpointTest`).

Pour la liste des routes : `php artisan route:list --path=api/v1`.
