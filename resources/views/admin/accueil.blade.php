<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tableau de Bord | Gestion Médicale</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="admin/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="admin/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Accueil</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <img src="admin/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Hôpital Plus</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="admin/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="Image Utilisateur">
        </div>
        <div class="info">
          <a href="#" class="d-block text-capitalize">{{ Auth::user()->name }}</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('secretaire') }}" class="nav-link">
              <i class="nav-icon fas fa-user-tie"></i>
              <p>Secrétaires <span class="badge badge-info right">2</span></p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('medecin') }}" class="nav-link">
              <i class="nav-icon fas fa-user-md"></i>
              <p>Médecins <span class="badge badge-info right">2</span></p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('ajouter_service')}}" class="nav-link">
              <i class="nav-icon fas fa-hospital"></i>
              <p>Services <span class="badge badge-info right">2</span></p>
            </a>
          </li>
          <li class="nav-item mt-4">
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p class="font-weight-bold">Déconnexion</p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tableau de Bord</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Accueil</a></li>
              <li class="breadcrumb-item active">Statistiques</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-outline card-primary">
              <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                  <h3 class="card-title text-bold">Flux des Patients</h3>
                  <a href="javascript:void(0);">Voir Rapport</a>
                </div>
              </div>
              <div class="card-body">
                <div class="d-flex">
                  <p class="d-flex flex-column">
                    <span class="text-bold text-lg">{{ $data->sum() }}</span>
                    <span class="text-muted">Inscriptions cette semaine</span>
                  </p>
                </div>
                <div class="position-relative mb-4">
                  <canvas id="patients-chart" height="250"></canvas>
                </div>
                <div class="d-flex flex-row justify-content-end">
                  <span class="mr-2">
                    <i class="fas fa-square text-primary"></i> Patients par jour
                  </span>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title text-bold">Nouveaux Patients</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-striped table-valign-middle">
                  <thead>
                  <tr>
                    <th>Patient</th>
                    <th>N° Dossier</th>
                    <th>Inscrit le</th>
                    <th>Statut</th>
                    <th class="text-center">Actions</th>
                  </tr>
                  </thead>
                  <tbody>
                  @forelse($patients as $patient)
                  <tr>
                    <td>
                      <img src="admin/dist/img/default-150x150.png" class="img-circle img-size-32 mr-2">
                      {{ $patient->nom }} {{ $patient->prenom }}
                    </td>
                    <td><span class="text-muted text-sm">{{ $patient->numero_dossier ?? 'N/A' }}</span></td>
                    <td>{{ $patient->created_at->format('d/m/Y') }}</td>
                    <td>
                      @if($patient->statut == 'urgent')
                        <span class="badge badge-danger">Urgent</span>
                      @else
                        <span class="badge badge-success">Stable</span>
                      @endif
                    </td>
                    <td class="text-center">
                      <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Aucun patient enregistré.</td>
                  </tr>
                  @endforelse
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 <a href="#">Hôpital Plus</a>.</strong>
    Tous droits réservés.
  </footer>
</div>

<script src="admin/plugins/jquery/jquery.min.js"></script>
<script src="admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="admin/dist/js/adminlte.js"></script>
<script src="admin/plugins/chart.js/Chart.min.js"></script>

<script>
  $(function () {
    'use strict'

    var $patientsChart = $('#patients-chart');
    new Chart($patientsChart, {
      type: 'bar',
      data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
          backgroundColor: '#007bff',
          borderColor: '#007bff',
          data: {!! json_encode($data) !!}
        }]
      },
      options: {
        maintainAspectRatio: false,
        legend: { display: false },
        scales: {
          yAxes: [{
            gridLines: { display: true, color: 'rgba(0, 0, 0, .05)' },
            ticks: {
              beginAtZero: true,
              fontStyle: 'bold',
              callback: function (v) { if (v % 1 === 0) return v; }
            }
          }],
          xAxes: [{
            gridLines: { display: false },
            ticks: { fontStyle: 'bold' }
          }]
        }
      }
    });
  });
</script>
</body>
</html>