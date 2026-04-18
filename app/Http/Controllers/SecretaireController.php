<?php

namespace App\Http\Controllers;

use App\Models\Disponibilite;
use App\Models\RendezVous;
use App\Models\Medecin;
use App\Models\Secretaire;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SecretaireController extends Controller
{
    public function planning_ajout()
    {
        $user = Auth::user();
        $secretaire = $user->secretaire;
        if (!$secretaire) {
            return redirect()->back()->withErrors("Profil secrétaire non trouvé.");
        }
        $planningGlobal = RendezVous::whereHas('medecin', function($query) use ($secretaire) {
            $query->where('service_id', $secretaire->service_id);
        })
        ->with(['patient.user', 'medecin.user'])
        ->orderBy('dateHeure', 'asc')
        ->get();
        $patients = Patient::with('user')->get();
        $medecins = Medecin::where('service_id', $secretaire->service_id)
            ->with('user')
            ->get();
        return view('secretaire.rdv_ajout', compact('planningGlobal', 'patients', 'medecins'));
    }

    public function planning(Request $request)
    {
        $secretaire = Auth::user()->secretaire;
        $dateSelect = $request->get('date', now()->format('Y-m-d'));
        $disponibilites = Disponibilite::where('jour', $dateSelect)
            ->whereHas('medecin', function($query) use ($secretaire) {
                $query->where('service_id', $secretaire->service_id);
            })
            ->with(['medecin.user', 'rendezVous.patient.user'])
            ->orderBy('heureDebut', 'asc')
            ->get();
        $medecins = \App\Models\Medecin::where('service_id', $secretaire->service_id)->with('user')->get();
        return view('secretaire.planning', compact('disponibilites', 'dateSelect', 'medecins'));
    }

    public function valider($id)
    {
        $rdv = \App\Models\RendezVous::findOrFail($id);
        $rdv->statut = 'valide';
        $rdv->save();
        return redirect()->route('rdv_gestion')->with('success', 'Rendez-vous validé !');
    }

    public function refuser($id)
    {
        $rdv = RendezVous::findOrFail($id);
        $rdv->statut = 'refuse';
        $rdv->save();
        if ($rdv->disponibilite) {
            $rdv->disponibilite->update(['estLibre' => true]);
        }
        return redirect()->route('rdv_gestion')->with('success', 'Rendez-vous refusé.');
    }

    public function reprogrammerRDV(RendezVous $rdv, Disponibilite $nouvelleDispo)
    {
        DB::transaction(function () use ($rdv, $nouvelleDispo) {
            $ancienneDispo = $rdv->disponibilite;

            $rdv->update([
                'disponibilite_id' => $nouvelleDispo->id,
                'dateHeure' => $nouvelleDispo->jour . ' ' . $nouvelleDispo->heureDebut,
                'statut' => 'en_attente'
            ]);

            if ($ancienneDispo) {
                $ancienneDispo->update(['estLibre' => true]);
            }
            $nouvelleDispo->update(['estLibre' => false]);
        });
    }

    public function ajouterManuel(Request $request)
    {
        $donnees = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'disponibilite_id' => 'required|exists:disponibilites,id',
            'motif' => 'nullable|string',
        ]);

        $secretaire = Auth::user()->secretaire;
        $dispo = Disponibilite::findOrFail($donnees['disponibilite_id']);
        $donnees['dateHeure'] = $dispo->jour . ' ' . $dispo->heureDebut;
        $secretaire->ajouterRDVManuel($donnees);
        $dispo->update(['estLibre' => false]);
        return redirect()->route('secretaire.planning', $secretaire->service_id)
                        ->with('success', 'Rendez-Vous manuel enregistré.');
    }

    public function formAjouter()
    {
        $secretaire = Auth::user()->secretaire;
        $medecins = Medecin::where('service_id', $secretaire->service_id)->with('user')->get();
        $patients = Patient::with('user')->get();
        return view('secretaire.ajouter_rdv', compact('medecins', 'patients'));
    }
    public function secretaire() {
        $secretaire = Secretaire::all();
        return view('admin.secretaire.secretaire', compact('secretaire'));
    }

    public function rdv_gestion()
    {
        $rendezvous = RendezVous::with(['patient.user', 'medecin.user'])->get();
        return view('secretaire.rdv', compact('rendezvous'));
    }
}
