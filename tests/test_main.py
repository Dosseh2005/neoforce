from fastapi.testclient import TestClient

from app.main import app

client = TestClient(app)


def test_health():
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json()["status"] == "ok"


def test_predict_progression():
    response = client.post("/predict", json={"exercise_id": 1, "recent_loads": [20, 21, 22]})
    data = response.json()
    assert response.status_code == 200
    assert data["stagnation"] is False
    assert data["suggested_load"] == 22.5


def test_predict_stagnation():
    response = client.post("/predict", json={"exercise_id": 1, "recent_loads": [22, 22, 22]})
    data = response.json()
    assert data["stagnation"] is True
    assert data["suggested_load"] == 22


def test_predict_refuse_liste_vide():
    response = client.post("/predict", json={"exercise_id": 1, "recent_loads": []})
    assert response.status_code == 422
