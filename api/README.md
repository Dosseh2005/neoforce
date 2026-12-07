# API Laravel (+ espace web coach et admin avec Filament)

Ce dossier contiendra le projet Laravel. Il sera créé à la carte Trello 06.

Composer refuse de créer un projet dans un dossier qui n'est pas vide. Il faut donc d'abord supprimer ce README, puis créer le projet (depuis la racine du dépôt, sous Windows) :

```bat
del api\README.md
composer create-project laravel/laravel api
```

Ensuite : Sanctum pour l'authentification du mobile, Filament pour les panels `/coach` et `/admin`, PostgreSQL comme base de données.
