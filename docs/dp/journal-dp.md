# Journal du Dossier Professionnel

Noter ici, au fil du projet, les choix techniques, les problèmes rencontrés et leurs solutions. Ce journal sert à rédiger le DP en mai.

Format d'une entrée :

## AAAA-MM-JJ – Titre

- **Contexte** :
- **Problème ou choix** :
- **Solutions envisagées** :
- **Décision et justification** :
- **Preuve** : capture, commit, lien

---

## 2026-12-07 – Création du dépôt

- **Contexte** : démarrage du développement de NeoForce.
- **Choix** : un seul dépôt (mono-repo) pour l'API, le mobile, le service IA et la documentation, afin de garder tout l'historique au même endroit.
- **Décision** : Docker est mis de côté pour l'instant (ne fonctionne pas sur le poste Windows : erreur WSL 14098). Le développement commence sans conteneurs ; Docker sera ajouté plus tard.

## 2026-12-07 – Choix du modèle de branches : GitHub Flow

- **Contexte** : le dépôt a démarré avec Git Flow (`main` + `develop` + une branche par fonctionnalité).
- **Problème ou choix** : le projet est mené par un seul développeur. La branche `develop` ajoutait une étape de fusion sans apporter de sécurité, et a déjà provoqué un décalage entre `main` en local et `main` sur GitHub.
- **Solutions envisagées** :
  - Git Flow : adapté à une équipe qui intègre du travail en parallèle et prépare des versions planifiées.
  - GitHub Flow : une seule branche permanente (`main`), une branche courte par carte Trello, fusion par Pull Request.
  - Commits directs sur `main` : rapide, mais aucune relecture ni traçabilité.
- **Décision et justification** : GitHub Flow. Il garde les bonnes pratiques utiles (branche par carte, Pull Request relue avec checklist, `main` protégée, versions marquées par des tags en fin de sprint) sans l'étape inutile pour un développeur seul.
- **Preuve** : `docs/conventions.md`, Pull Request de passage à GitHub Flow.
