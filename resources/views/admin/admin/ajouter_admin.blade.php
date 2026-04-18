<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenue</h1>
    <form action="{{ route('enregistrer_admin') }}" method="POST">
        @csrf
        <div>
            <label>Nom</label>
            <input type="text" name="nom" placeholder="Nom de l'adminitrateur" value="{{ old('nom') }}" required>
        </div>
        <div>
            <label>Prénom</label>
            <input type="text" name="prenom" placeholder="Prénom de l'adminitrateur" value="{{ old('prenom') }}" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" placeholder="E-mail de l'adminitrateur" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Niveau d'acces</label>
            <select name="niveau_acces" required>
                <option value="">--- Choisir un niveau d'accès ---</option>
                <option value="0">Niveau 0</option>
                <option value="1">Niveau 1</option>
                <option value="2">Niveau 2</option>
            </select>
        </div>
        <div>
            <button type="submit">Enregistrer</button>
        </div>
         <div>
            <a href="{{ url('/accueil') }}">Retour</a>
        </div>
    </form>
</body>
</html>