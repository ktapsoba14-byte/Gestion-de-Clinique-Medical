<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Disponibilite</h1>
    <form action="{{ route('enregistrer_dispo') }}" method="POST">
        @csrf
        <input type="hidden" name="medecin_id">

        <div>
            <label>Date</label>
            <input type="date" name="jour" required>
        </div>
        <div>
            <label>Heure de début</label>
            <input type="time" name="heureDebut" required>
        </div>
        <div>
            <label>Heure de fin</label>
            <input type="time" name="heureFin" required>
        </div>
        <button type="submit">Ajouter la disponibilité</button>
    </form>
    <div>
        <a href="{{ url('disponibilite') }}">Retour</a>
    </div>
</body>
</html>