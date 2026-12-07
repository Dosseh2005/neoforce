# Conventions de travail

## Branches

| Branche | Usage |
| --- | --- |
| `main` | Version stable, présentable au jury |
| `develop` | Travail en cours, intégré au fil de l'eau |
| `feature/<numero-carte>-<nom>` | Une branche par carte Trello, par ex. `feature/06-authentification` |

Une fois une carte terminée : pull request de `feature/...` vers `develop`. À chaque étape terminée : fusion de `develop` vers `main`.

## Messages de commit

Format : `type: description courte`

| Type | Usage |
| --- | --- |
| `feat` | Nouvelle fonctionnalité |
| `fix` | Correction de bug |
| `test` | Ajout ou modification de tests |
| `docs` | Documentation |
| `chore` | Configuration, dépendances, outillage |

Exemples : `feat: inscription et connexion avec Sanctum`, `test: calcul de la récupération musculaire`.

## Règles

- Un commit chaque jour de travail.
- Jamais de fichier `.env` ni de clé dans le dépôt.
- Les tests doivent passer avant chaque fusion.
