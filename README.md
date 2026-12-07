# NeoForce

Application de coaching en musculation : une application mobile pour l'utilisateur, un site web pour le coach et l'administrateur, et un moteur d'intelligence artificielle qui génère les séances selon la récupération musculaire, le matériel et l'objectif.

Projet du Dossier Professionnel du titre Concepteur Développeur d'Applications (Bachelor 3, ESIEE IT / Coding Factory).

## Organisation du dépôt (mono-repo)

| Dossier | Contenu | Technologie |
|---|---|---|
| `api/` | API REST + espace web coach et admin | Laravel, Sanctum, Filament |
| `mobile/` | Application de l'utilisateur | Flutter |
| `ai-service/` | Prédiction de progression (machine learning) | Python, FastAPI, scikit-learn |
| `docs/` | Conception (MCD, UML, architecture), conventions, journal du DP | – |

Chaque dossier contient son propre `README.md` qui explique comment créer et lancer la partie concernée.

## Technologies

- Mobile : Flutter
- API et web : Laravel (Sanctum pour le mobile, Filament pour les panels coach et admin)
- Base de données : PostgreSQL
- Assistant IA : API Mistral (offre gratuite Experiment, partage des données pour l'entraînement désactivé)
- Exercices : base open source wger (licence CC-BY-SA)
- Paiement : Stripe en mode test
- Suivi des tâches : Trello (méthode agile, priorités MoSCoW)

## Règles de travail

Voir [docs/conventions.md](docs/conventions.md) : branches, messages de commit, Pull Requests.

## Auteur

Dosseh APETI
