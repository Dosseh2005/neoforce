# Conception (carte Trello 04)

Ranger ici les livrables de conception, dans cet ordre :

| Ordre | Livrable | Outil gratuit | Fichier |
|---|---|---|---|
| 1 | MCD (Merise) | Looping | `mcd.png` + `mcd.loo` |
| 2 | MLD / schéma PostgreSQL | Looping | `mld.png` |
| 3 | Diagramme de cas d'utilisation (utilisateur, coach, admin) | draw.io | `cas-utilisation.png` |
| 4 | Séquence : génération d'une séance | draw.io ou Mermaid | `sequence-generation-seance.png` |
| 5 | Séquence : question à l'Assistant IA | draw.io ou Mermaid | `sequence-assistant-ia.png` |
| 6 | Schéma d'architecture | draw.io | `architecture.png` |

Commencer par le MCD : toute l'API en dépend.

## Tables à modéliser (carte 04)

- Utilisateurs : `users` (avec rôle), `profiles`, `user_equipment`
- Exercices : `muscles`, `equipment`, `exercises`, `exercise_muscle`, `exercise_alternatives`
- Séances : `workouts`, `workout_exercises`, `sets`, `muscle_recovery`
- Coach humain : `coach_clients`, `programs`, `program_workouts`, `messages`
- Assistant IA : `ai_conversations`, `ai_messages`, `predictions`
- Autres : `nutrition_goals`, `subscriptions`
