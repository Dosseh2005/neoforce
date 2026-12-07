# Conventions de travail

Même seul sur le projet, on travaille comme dans une équipe professionnelle : une carte Trello = une branche = une Pull Request. L'historique Git sert aussi de preuve pour le Dossier Professionnel.

## Branches

| Branche | Rôle |
|---|---|
| `main` | Version stable, celle qu'on montre au jury. On n'y code jamais directement. |
| `develop` | Intégration : le travail terminé y arrive par Pull Request. |
| `feature/<numero>-<sujet>` | Une branche par carte Trello. Exemple : `feature/06-auth-api` |
| `fix/<sujet>` | Correction d'un bug. Exemple : `fix/connexion-token` |
| `docs/<sujet>` | Documentation seulement. Exemple : `docs/mcd` |

## Cycle pour chaque carte Trello

1. Déplacer la carte dans « En cours ».
2. Partir de `develop` à jour et créer sa branche :
   ```bash
   git checkout develop
   git pull
   git checkout -b feature/06-auth-api
   ```
3. Coder par petites étapes, un commit par étape qui fonctionne :
   ```bash
   git add .
   git commit -m "feat(api): inscription avec Sanctum"
   ```
4. Envoyer la branche :
   ```bash
   git push -u origin feature/06-auth-api
   ```
5. Sur GitHub, ouvrir une Pull Request de la branche vers `develop`, relire ses propres changements, cocher la checklist, puis fusionner (« Merge »).
6. Déplacer la carte dans « Terminé » et supprimer la branche.
7. À chaque étape importante (fin d'un sprint), fusionner `develop` dans `main` par une Pull Request.

## Messages de commit (Conventional Commits)

Format : `type(partie): description courte au présent`

| Type | Quand l'utiliser |
|---|---|
| `feat` | Nouvelle fonctionnalité |
| `fix` | Correction de bug |
| `docs` | Documentation |
| `test` | Ajout ou modification de tests |
| `refactor` | Réorganisation du code sans changer le comportement |
| `chore` | Configuration, dépendances, outils |

Parties possibles : `api`, `mobile`, `ai`, `web`, `docs`.

Exemples :
- `feat(mobile): écran de connexion`
- `fix(api): erreur 500 quand l'e-mail existe déjà`
- `docs: ajout du MCD`

## Avant chaque commit

- Lancer `git status` et vérifier qu'aucun fichier `.env` ni secret n'apparaît.
- Le code se lance sans erreur.
- Les tests de la partie modifiée passent.
