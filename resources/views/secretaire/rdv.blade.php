<x-app-layout>
<style>
    :root {
        --primary: #4361ee;
        --success: #2ec4b6;
        --danger: #e71d36;
        --warning: #ff9f1c;
        --bg-light: #f8f9fc;
        --text-main: #2b2d42;
        --text-muted: #8d99ae;
    }

    /* Conteneur principal */
    .management-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid #edf2f7;
        margin-top: 2rem;
    }

    /* Header plus fin et élégant */
    .management-header {
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
    }

    .management-title {
        color: var(--text-main);
        font-weight: 700;
        font-size: 1.25rem;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .management-title i {
        color: var(--primary);
        background: rgba(67, 97, 238, 0.1);
        padding: 10px;
        border-radius: 12px;
        margin-right: 15px;
    }

    /* Table Moderne */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead th {
        background: var(--bg-light);
        padding: 1rem 1.5rem;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #edf2f7;
    }

    .modern-table tbody tr {
        transition: background 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #fcfdfe;
    }

    .modern-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafd;
    }

    /* Cellules Spécifiques */
    .date-cell {
        min-width: 140px;
    }

    .date-main {
        display: block;
        color: var(--text-main);
        font-weight: 600;
        font-size: 0.95rem;
    }

    .date-sub {
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .user-info {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        color: var(--text-main);
    }

    .user-role {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* Badges Style "Pill" Moderne */
    .status-badge {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .status-valide { background: rgba(46, 196, 182, 0.1); color: #009688; }
    .status-refuse { background: rgba(231, 29, 54, 0.1); color: #d62828; }
    .status-attente { background: rgba(255, 159, 28, 0.1); color: #f39c12; }

    /* Boutons d'action minimalistes */
    .action-btn {
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-approve {
        background: var(--primary);
        color: white;
    }

    .btn-approve:hover {
        background: #3046bc;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    .btn-reject {
        background: white;
        color: var(--danger);
        border: 1px solid #f8d7da;
    }

    .btn-reject:hover {
        background: #fff5f5;
    }

    .motif-text {
        max-width: 200px;
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.4;
    }
</style>

<div class="container-fluid">
    <div class="management-card">
        <div class="management-header">
            <h3 class="management-title">
                <i class="fas fa-calendar-alt"></i> 
                Rendez-vous à traiter
            </h3>
        </div>

        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-4" style="border-radius: 12px;">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Information Patient</th>
                            <th>Médecin assigné</th>
                            <th>Motif de visite</th>
                            <th class="text-center">Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezvous as $rdv)
                        <tr>
                            <td class="date-cell">
                                <span class="date-main">{{ \Carbon\Carbon::parse($rdv->dateHeure)->format('d F Y') }}</span>
                                <span class="date-sub"><i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($rdv->dateHeure)->format('H:i') }}</span>
                            </td>
                            <td>
                                <div class="user-info">
                                    <span class="user-name">{{ $rdv->patient->user->last_name }} {{ $rdv->patient->user->first_name }}</span>
                                    <span class="user-role">ID: #{{ $rdv->patient->id }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="user-info">
                                    <span class="user-name" style="color: var(--primary);">Dr. {{ $rdv->medecin->user->last_name }}</span>
                                    <span class="user-role">{{ $rdv->medecin->specialite }}</span>
                                </div>
                            </td>
                            <td>
                                <p class="motif-text">{{ $rdv->motif ?? 'Consultation générale' }}</p>
                            </td>
                           <td class="text-center">
                                @if($rdv->statut === 'valide')
                                    <span class="status-badge status-valide">Confirmé</span>
                                @elseif($rdv->statut === 'refuse')
                                    <span class="status-badge status-refuse">Refusé</span>
                                @else
                                    <span class="status-badge status-attente">En attente</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($rdv->status === 'en_attente' || is_null($rdv->status))
                                    <div class="d-flex justify-content-end align-items-center" style="gap: 10px;">
                                        <!-- Formulaire pour Valider -->
                                        <form action="{{ route('secretaire.rdv.valider', $rdv->id) }}" method="POST">
                                            @csrf
                                             <!-- OBLIGATOIRE pour correspondre à Route::patch -->
                                            
                                            <button type="submit" class="action-btn btn-approve">
                                                <i class="fas fa-check"></i> Accepter
                                            </button>
                                        </form>

                                        <!-- Formulaire pour Refuser -->
                                        <form action="{{ route('secretaire.rdv.refuser', $rdv->id) }}" method="POST">
                                            @csrf
                                             <!-- OBLIGATOIRE -->
                                            
                                            <button type="submit" class="action-btn btn-reject" onclick="return confirm('Confirmer le refus ?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small font-italic"><i class="fas fa-history mr-1"></i>Traité</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($rdv->statut === 'en_attente' || is_null($rdv->statut))
                                    <div class="d-flex justify-content-end align-items-center" style="gap: 10px;">
                                        <!-- Ton bouton Accepter existant -->
                                        <form action="{{ route('secretaire.rdv.valider', $rdv->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-btn btn-approve"><i class="fas fa-check"></i></button>
                                        </form>

                                        <!-- NOUVEAU : Bouton Reprogrammer (Ouvre le modal) -->
                                        <button type="button" class="action-btn" style="background: var(--warning); color: white;" 
                                                data-toggle="modal" data-target="#reprogrammerModal{{ $rdv->id }}">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>

                                        <!-- Ton bouton Refuser existant -->
                                        <form action="{{ route('secretaire.rdv.refuser', $rdv->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-btn btn-reject"><i class="fas fa-times"></i></button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small font-italic"><i class="fas fa-history mr-1"></i>Traité</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/blue/waiting.svg" style="width: 150px; margin-bottom: 20px; opacity: 0.6;">
                                <p class="text-muted">Aucun rendez-vous ne nécessite votre attention pour le moment.</p>
                            </td>
                        </tr>
                        <!-- Modal Reprogrammer -->
                            <div class="modal fade" id="reprogrammerModal{{ $rdv->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content" style="border-radius: 16px; border: none;">
                                        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9;">
                                            <h5 class="modal-title font-weight-bold">Reprogrammer le RDV</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('secretaire.reprogrammer', $rdv->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="text-muted small">Sélectionnez un nouveau créneau pour le <strong>Dr. {{ $rdv->medecin->user->last_name }}</strong></p>
                                                
                                                <div class="form-group">
                                                    <label class="font-weight-bold small text-uppercase">Disponibilités libres :</label>
                                                    <select name="nouvelle_dispo_id" class="form-control" required style="border-radius: 8px;">
                                                        <option value="">-- Choisir un créneau --</option>
                                                        @foreach($rdv->medecin->disponibilites->where('estLibre', true) as $dispo)
                                                            <option value="{{ $dispo->id }}">
                                                                Le {{ \Carbon\Carbon::parse($dispo->jour)->format('d/m/Y') }} à {{ $dispo->heureDebut }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="border-top: none;">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 10px;">Annuler</button>
                                                <button type="submit" class="btn btn-primary" style="border-radius: 10px; background: var(--primary);">Confirmer le déplacement</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($rendezvous instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="p-4 border-top">
            {{ $rendezvous->links() }}
        </div>
        @endif
    </div>
</div>
</x-app-layout>