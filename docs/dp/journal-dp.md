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
