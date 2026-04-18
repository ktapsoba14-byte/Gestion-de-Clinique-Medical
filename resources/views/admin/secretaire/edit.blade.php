<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un Secrétaire | AdminLTE</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Content Wrapper -->
    <div class="content-wrapper" style="margin-left: 0px;">
        
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Gestion du personnel</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        
                        <div class="card card-warning shadow">
                            <div class="card-header text-white" style="background-color: #ff851b;">
                                <h3 class="card-title">Modifier les informations - {{ $secretaire->user->first_name }} {{ $secretaire->user->last_name }}</h3>
                            </div>

                            <form action="{{ route('secretaire.update', $secretaire->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="card-body">
                               
                                    @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                            <h5><i class="icon fas fa-ban"></i> Attention !</h5>
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nom</label>
                                                <input type="text" name="last_name" class="form-control" placeholder="Nom" value="{{ old('last_name', $secretaire->user->last_name) }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Prénom</label>
                                                <input type="text" name="first_name" class="form-control" placeholder="Prénom" value="{{ old('first_name', $secretaire->user->first_name) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Email</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" name="email" class="form-control" placeholder="E-mail" value="{{ old('email', $secretaire->user->email) }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Service / Poste Interne</label>
                                        <select name="posteInterne" class="form-control" required>
                                            <option value="">--- Choisir un service ---</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->nomService }}" 
                                                    {{ old('posteInterne', $secretaire->posteInterne) == $service->nomService ? 'selected' : '' }}>
                                                    {{ $service->nomService }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-warning text-white" style="background-color: #ff851b;">
                                        <i class="fas fa-save"></i> Mettre à jour
                                    </button>
                                    <a href="{{ route('secretaire') }}" class="btn btn-default float-right">
                                        <i class="fas fa-arrow-left"></i> Retour
                                    </a>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/dist/js/adminlte.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $(".alert").delay(4000).slideUp(500);
    });
</script>

</body>
</html>