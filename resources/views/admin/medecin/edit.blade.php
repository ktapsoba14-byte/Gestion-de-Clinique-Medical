<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Médecin | AdminLTE</title>
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="wrapper">
    <div class="content-wrapper" style="margin-left: 0px;">
        <section class="content-header">
            <div class="container-fluid"><h1>Édition du profil Médecin</h1></div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-primary shadow">
                        <div class="card-header">
                            <h3 class="card-title">Modifier : Dr. {{ $medecin->user->last_name }}</h3>
                        </div>

                        <form action="{{ route('medecin.update', $medecin->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Nom</label>
                                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $medecin->user->last_name) }}" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Prénom</label>
                                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $medecin->user->first_name) }}" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $medecin->user->email) }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Matricule</label>
                                        <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $medecin->matricule) }}" readonly>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Spécialité (Service)</label>
                                        <select name="specialite" class="form-control" required>
                                            @foreach($services as $service)
                                                <option value="{{ $service->nomService }}" {{ (old('specialite', $medecin->specialite) == $service->nomService) ? 'selected' : '' }}>
                                                    {{ $service->nomService }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                                <a href="{{ route('medecin') }}" class="btn btn-default float-right">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log("Tentative de soumission...");
    });

    // Vérifie s'il y a des champs invalides qui bloquent
    document.querySelector('form').addEventListener('invalid', (function(){
        return function(e) {
            e.preventDefault();
            console.error("Champ invalide : ", e.target.name);
            alert("Le champ " + e.target.name + " bloque la soumission.");
        };
    })(), true);
</script>
</body>
</html>