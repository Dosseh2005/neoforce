"""Moteur IA de NeoForce.

Service appelé uniquement par l'API Laravel, jamais directement par l'application mobile.
"""

from fastapi import FastAPI
from pydantic import BaseModel, Field

app = FastAPI(
    title="Moteur IA de NeoForce",
    version="0.1.0",
)


class PredictionRequest(BaseModel):
    exercise_id: int
    recent_loads: list[float] = Field(
        ..., min_length=1, description="Dernières charges réalisées, en kg, de la plus ancienne à la plus récente"
    )


class PredictionResponse(BaseModel):
    exercise_id: int
    suggested_load: float
    stagnation: bool
    method: str


@app.get("/health")
def health() -> dict:
    return {"status": "ok", "service": "neoforce"}


@app.post("/predict", response_model=PredictionResponse)
def predict(request: PredictionRequest) -> PredictionResponse:
    """Règle simple provisoire, remplacée plus tard par le modèle de machine learning (carte 24).

    - Si la charge n'a pas augmenté sur les 3 dernières séances : stagnation détectée.
    - Sinon : on propose +2,5 %, arrondi au demi-kilo.
    """
    loads = request.recent_loads
    last = loads[-1]
    stagnation = len(loads) >= 3 and max(loads[-3:]) <= loads[-3]
    suggested = last if stagnation else round(last * 1.025 * 2) / 2
    return PredictionResponse(
        exercise_id=request.exercise_id,
        suggested_load=suggested,
        stagnation=stagnation,
        method="regle-simple-v0",
    )
