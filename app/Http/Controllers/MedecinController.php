<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Disponibilite;
use App\Models\Patient;
use App\Models\Secretaire;

class MedecinController extends Controller
{

    public function disponibilite()
    {
        return view('disponibilite.disponibilite');
    }

    public function ajout_disponibilite()
    {
        return view('disponibilite.ajouter_dispo');
    }
    
    public function enregistrer_dispo(Request $request)
    {
        $valider = $request->validate([
            'jour' => 'required|date|after_or_equal:today',
            'heureDebut' => 'required',
            'heureFin' => 'required|after:heureDebut',
        ]);

        $user = Auth::user();
        $medecin = $user->medecin;
        if (!$medecin) {
            return back()->withErrors("Erreur : Aucun profil médecin n'est lié à votre compte utilisateur (ID: {$user->id}). Vérifiez la relation dans le modèle User.");
        }
        try {
            $medecin->ajouterDisponibilite($valider);
            return back()->with('success', 'Disponibilité enregistrée avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors("Erreur technique : " . $e->getMessage());
        }
    }

   public function consulterPlanning(Request $request)
    {
        $medecin = Auth::user()->medecin;
        if (!$medecin) {
            return redirect()->back()->withErrors("Profil médecin non trouvé.");
        }

        $dateSelect = $request->get('date', now()->format('Y-m-d'));
        $disponibilites = Disponibilite::where('medecin_id', $medecin->id)
            ->where('jour', $dateSelect)
            ->with(['rendezVous.patient.user'])
            ->orderBy('heureDebut', 'asc')
            ->get();
        return view('medecin.planning', compact('medecin', 'disponibilites', 'dateSelect'));
    }

    public function mesPatients(Request $request)
    {
        $medecin = Auth::user()->medecin;
        $patients = Patient::whereHas('rendezVous', function ($query) use ($medecin) {
            $query->where('medecin_id', $medecin->id);
        })
        ->with(['user', 'rendezVous' => function ($query) use ($medecin) {
            $query->where('medecin_id', $medecin->id)->orderBy('dateHeure', 'desc');
        }])
        ->get()
        ->map(function ($patient) {
            $patient->nb_termines = $patient->rendezVous->where('statut', 'Terminé')->count();
            $patient->nb_programmes = $patient->rendezVous->where('statut', 'Programme')->count();
            $patient->derniere_visite = $patient->rendezVous->where('statut', 'Terminé')->first();
            return $patient;
        });

        return view('medecin.patient', compact('patients'));
    }
}
