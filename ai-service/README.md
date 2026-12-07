# Service IA (Python, FastAPI, scikit-learn)

Ce dossier contiendra le service de prédiction de progression (carte Trello 24 : prochaine charge conseillée et détection des stagnations). Il est appelé par l'API Laravel.

Mise en place (plus tard) :

```bash
python -m venv .venv
.venv\Scripts\activate
pip install fastapi uvicorn scikit-learn pandas
```

L'Assistant IA conversationnel (carte 23) n'est pas ici : il est appelé directement depuis l'API Laravel vers l'API Mistral.
