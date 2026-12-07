# Application mobile Flutter

L'application mobile se développe **sur Windows** (pas dans le Codespace), et se teste sur un **téléphone Android réel** branché en USB.

## Créer le projet Flutter (carte 11 du Trello)

Sur ton PC, dans le dossier du dépôt cloné :

```bash
cd mobile
flutter create --org com.neoforce --project-name neoforce_mobile .
flutter run
```

## Organisation prévue

| Dossier | Rôle |
| --- | --- |
| `lib/core` | Thème (couleurs et typographie de la charte), constantes, client HTTP |
| `lib/features/auth` | Connexion, inscription |
| `lib/features/onboarding` | Questions de départ |
| `lib/features/workout` | Séance du jour, séance en cours, fiche exercice, résumé |
| `lib/features/progress` | Historique, récupération musculaire |
| `lib/features/nutrition` | Objectifs nutritionnels |
| `lib/features/assistant` | Assistant IA |
| `lib/features/coach` | Messages avec le coach |
| `lib/features/profile` | Profil et paramètres |

L'adresse de l'API (le port 8000 du Codespace, rendu public) se règle dans `lib/core`.
