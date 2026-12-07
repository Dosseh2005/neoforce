# Architecture

## Vue d'ensemble

- **Application mobile (Flutter)** : utilisée par les sportifs.
- **Site web (Filament, dans Laravel)** : espace coach et back-office admin.
- **API Laravel** : seul point d'entrée vers la base de données et les services.
- **PostgreSQL** : une seule base pour le mobile et le web.
- **Moteur NeoForce (FastAPI)** : récupération, génération et prédictions.
- **Modèle de langage** : Assistant IA, appelé uniquement par l'API.
- **Stripe** : abonnements, en mode test.

## Règles importantes

1. Les clés (modèle de langage, Stripe) restent sur le serveur, jamais dans l'application mobile.
2. Un utilisateur ne voit que ses données, un coach que ses clients.
3. Si l'utilisateur a un coach, c'est la séance validée par le coach qui s'affiche.
4. Si l'utilisateur a un coach, l'Assistant IA ne modifie jamais le programme.
