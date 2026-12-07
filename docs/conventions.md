# Conventions de travail

Même seul sur le projet, on travaille comme dans une équipe professionnelle : une carte Trello = une branche = une Pull Request. L'historique Git sert aussi de preuve pour le Dossier Professionnel.

## Modèle de branches : GitHub Flow

Le projet suit **GitHub Flow** : une seule branche permanente (`main`) et une branche courte par carte Trello, fusionnée par Pull Request.

Pourquoi pas Git Flow (avec une branche `develop`) : Git Flow sert quand plusieurs développeurs intègrent leur travail en parallèle. Avec un seul développeur, `develop` ajoute une étape sans apporter de sécurité supplémentaire. GitHub Flow est plus simple et reste une pratique professionnelle courante.

| Branche | Rôle |
|---|---|
| `main` | Version stable, celle qu'on montre au jury. Protégée : on n'y pousse jamais directement, tout passe par Pull Request. |
| `feature/<numero>-<sujet>` | Une branche par carte Trello. Exemple : `feature/06-auth-api` |
| `fix/<sujet>` | Correction d'un bug. Exemple : `fix/connexion-token` |
| `docs/<sujet>` | Documentation seulement. Exemple : `docs/mcd` |
| `chore/<sujet>` | Configuration, outils, organisation. Exemple : `chore/github-flow` |

## Cycle pour chaque carte Trello

1. Déplacer la carte dans « En cours ».
2. Partir de `main` à jour et créer sa branche :
   ```bash
   git checkout main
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
5. Sur GitHub, ouvrir une Pull Request de la branche vers `main`, relire ses propres changements (onglet « Files changed »), cocher la checklist, puis fusionner (« Merge »).
6. Déplacer la carte dans « Terminé » et supprimer la branche (bouton « Delete branch » sur GitHub, puis en local) :
   ```bash
   git checkout main
   git pull
   git branch -d feature/06-auth-api
   ```

## Versions (tags et releases)

À la fin de chaque sprint, on marque l'état de `main` avec un numéro de version (Semantic Versioning : `MAJEUR.MINEUR.CORRECTIF`).

- `v0.x.0` pendant le développement : `v0.1.0` après la conception, `v0.2.0` après l'API de base, etc.
- `v1.0.0` pour la version présentée au jury.

Sur GitHub : **Releases → Draft a new release**, créer le tag (ex. `v0.1.0`) sur `main`, puis lister ce qui a été livré pendant le sprint.

## Protection de `main` (réglage GitHub)

Settings → Branches → règle sur `main` : **Pull Request obligatoire**, sans approbation obligatoire (GitHub ne permet pas d'approuver sa propre Pull Request).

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
