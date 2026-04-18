<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Service</h1>
    <form action="{{ route('enregistrer_service') }}" method="POST">
        @csrf
        <div>
            <label>Nom Service</label>
            <input type="text" name="nomService" placeholder="Nom du service" value="{{ old('nom') }}" required>
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" placeholder="Prénom de l'adminitrateur" value="{{ old('prenom') }}" required>
        </div>
        <div>
            <button type="submit">Enregistrer</button>
        </div>
    </form>
     <div>
        <a href="{{ url('/accueil') }}">Retour</a>
    </div>
</body>
</html>